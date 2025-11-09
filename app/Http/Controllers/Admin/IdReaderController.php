<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Google\Cloud\Vision\V1\Client\ImageAnnotatorClient;
use Google\Cloud\Vision\V1\Image;
use Google\Cloud\Vision\V1\AnnotateImageRequest;
use Google\Cloud\Vision\V1\Feature;
use Google\Cloud\Vision\V1\Feature\Type;
use Google\Cloud\Vision\V1\BatchAnnotateImagesRequest;

class IdReaderController extends AdminController
{
    /**
     * Display the ID reader tool.
     */
    public function index()
    {
        return view('admin.id-reader.index');
    }

    /**
     * Store ID data as a new user record.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'surname' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'place_of_birth' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'id_number' => 'nullable|string|max:255', // ID number is optional - accounts can exist without it
            'gender' => 'nullable|string|max:255',
            'marital_status' => 'nullable|string|max:255',
            'husband_name' => 'nullable|string|max:255',
            'registration_number' => 'nullable|string|max:255',
            'neighborhood' => 'nullable|string|max:255',
            'governorate' => 'nullable|string|max:255',
            'district' => 'nullable|string|max:255',
            'date_of_issue' => 'nullable|date',
            'blood_type' => 'nullable|string|max:10',
            'front_image' => 'nullable|string', // Base64 image data
        ]);

        // Check if ID number already exists (only if provided)
        if (!empty($validated['id_number'])) {
            $existingUser = User::where('id_number', $validated['id_number'])->first();
            if ($existingUser) {
                return response()->json([
                    'success' => false,
                    'message' => 'A record with this ID number already exists.',
                    'existing_user_id' => $existingUser->id,
                ], 422);
            }
        }

        // Extract face image if front_image is provided
        $faceImagePath = null;
        if (!empty($validated['front_image'])) {
            $faceImagePath = $this->extractFaceImage($validated['front_image']);
            if ($faceImagePath) {
                $validated['image'] = $faceImagePath;
            }
            unset($validated['front_image']); // Remove from validated data
        }

        // Set required fields for authentication (if not already set)
        // These are required by the users table but not provided by ID card data
        if (empty($validated['username'])) {
            // Generate username from name (id_number is optional)
            $username = !empty($validated['name']) ? strtolower(str_replace(' ', '', $validated['name'])) : 'user';
            if (!empty($validated['id_number'])) {
                $username .= '_' . $validated['id_number'];
            } else {
                // If no id_number, use a unique identifier
                $username .= '_' . uniqid();
            }
            // Ensure uniqueness
            $baseUsername = $username;
            $counter = 1;
            while (User::where('username', $username)->exists()) {
                $username = $baseUsername . '_' . $counter;
                $counter++;
            }
            $validated['username'] = $username;
        }

        if (empty($validated['email'])) {
            // Generate a placeholder email (user will need to update it later)
            // Use id_number if available, otherwise use a unique ID
            $identifier = !empty($validated['id_number']) ? $validated['id_number'] : uniqid();
            $email = 'id_' . $identifier . '@dakhiliyati.local';
            // Ensure uniqueness
            $baseEmail = $email;
            $counter = 1;
            while (User::where('email', $email)->exists()) {
                $email = str_replace('@dakhiliyati.local', '_' . $counter . '@dakhiliyati.local', $baseEmail);
                $counter++;
            }
            $validated['email'] = $email;
        }

        if (empty($validated['password'])) {
            // Set a random password (user will need to set their own via registration)
            $validated['password'] = \Hash::make(uniqid('temp_', true));
        }

        // Create user with ID data
        \Log::info('Creating user with data:', $validated);
        $user = User::create($validated);
        \Log::info('User created with ID: ' . $user->id);

        // Assign citizen role by default
        $citizenRole = Role::where('slug', 'citizen')->first();
        if ($citizenRole) {
            $user->roles()->attach($citizenRole->id);
            \Log::info('Citizen role attached to user ' . $user->id);
        } else {
            \Log::warning('Citizen role not found!');
        }

        return response()->json([
            'success' => true,
            'message' => 'ID data saved successfully',
            'user_id' => $user->id,
        ]);
    }

    /**
     * Extract face image from ID card using Google Cloud Vision API
     */
    private function extractFaceImage($base64Image)
    {
        try {
            // Decode base64 image
            $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64Image));
            if (!$imageData) {
                return null;
            }

            // Get credentials
            $credentials = $this->getCredentials();
            if (!$credentials) {
                return null;
            }

            // Initialize Google Cloud Vision client
            $imageAnnotator = new ImageAnnotatorClient([
                'credentials' => $credentials
            ]);

            // Create image object
            $image = new Image();
            $image->setContent($imageData);

            // Create feature for face detection
            $feature = new Feature();
            $feature->setType(Type::FACE_DETECTION);

            // Create annotate image request
            $annotateRequest = new AnnotateImageRequest();
            $annotateRequest->setImage($image);
            $annotateRequest->setFeatures([$feature]);

            // Create batch request
            $batchRequest = new BatchAnnotateImagesRequest();
            $batchRequest->setRequests([$annotateRequest]);

            // Perform face detection
            $response = $imageAnnotator->batchAnnotateImages($batchRequest);
            $responses = $response->getResponses();

            if ($responses && count($responses) > 0) {
                $firstResponse = $responses[0];
                $faces = $firstResponse->getFaceAnnotations();

                if ($faces && count($faces) > 0) {
                    // Get the first (largest) face
                    $face = $faces[0];
                    $boundingPoly = $face->getBoundingPoly();
                    $vertices = $boundingPoly->getVertices();

                    if (count($vertices) >= 4) {
                        // Get face coordinates
                        $verticesArray = [];
                        foreach ($vertices as $vertex) {
                            $verticesArray[] = [
                                'x' => $vertex->getX(),
                                'y' => $vertex->getY()
                            ];
                        }
                        $x1 = min(array_column($verticesArray, 'x'));
                        $y1 = min(array_column($verticesArray, 'y'));
                        $x2 = max(array_column($verticesArray, 'x'));
                        $y2 = max(array_column($verticesArray, 'y'));

                        // Check if GD extension is available
                        if (!function_exists('imagecreatefromstring')) {
                            \Log::warning('GD extension not available. Cannot extract face image.');
                            return null;
                        }

                        // Load original image
                        $originalImage = \imagecreatefromstring($imageData);
                        if (!$originalImage) {
                            \Log::warning('Failed to create image from string');
                            return null;
                        }

                        // Get image dimensions
                        $width = \imagesx($originalImage);
                        $height = \imagesy($originalImage);

                        // Calculate crop coordinates (add padding)
                        $padding = 20;
                        $cropX = max(0, $x1 - $padding);
                        $cropY = max(0, $y1 - $padding);
                        $cropWidth = min($width - $cropX, $x2 - $x1 + ($padding * 2));
                        $cropHeight = min($height - $cropY, $y2 - $y1 + ($padding * 2));

                        // Create cropped image
                        $croppedImage = \imagecrop($originalImage, [
                            'x' => $cropX,
                            'y' => $cropY,
                            'width' => $cropWidth,
                            'height' => $cropHeight
                        ]);

                        if ($croppedImage) {
                            // Save cropped image
                            $filename = 'faces/' . uniqid() . '_' . time() . '.jpg';
                            $path = storage_path('app/public/' . $filename);
                            
                            // Create directory if it doesn't exist
                            if (!file_exists(dirname($path))) {
                                mkdir(dirname($path), 0755, true);
                            }

                            \imagejpeg($croppedImage, $path, 90);
                            \imagedestroy($croppedImage);
                            \imagedestroy($originalImage);

                            $imageAnnotator->close();

                            return $filename;
                        }

                        \imagedestroy($originalImage);
                    }
                }
            }

            $imageAnnotator->close();
        } catch (\Exception $e) {
            \Log::error('Face extraction error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Get Google Cloud credentials
     */
    private function getCredentials()
    {
        // Option 1: Credentials file path
        if ($credentialsPath = config('services.google.credentials_path')) {
            if (file_exists($credentialsPath)) {
                return json_decode(file_get_contents($credentialsPath), true);
            }
        }

        // Option 2: Credentials JSON string
        if ($credentialsJson = config('services.google.credentials_json')) {
            return json_decode($credentialsJson, true);
        }

        // Option 3: Environment variable path
        if ($envPath = env('GOOGLE_APPLICATION_CREDENTIALS')) {
            if (file_exists($envPath)) {
                return json_decode(file_get_contents($envPath), true);
            }
        }

        return null;
    }
}

