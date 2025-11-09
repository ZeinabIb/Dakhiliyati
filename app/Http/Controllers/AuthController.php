<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserFaceImage;
use App\Models\Role;
use App\Services\FaceRecognitionService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    protected $faceRecognitionService;

    public function __construct(FaceRecognitionService $faceRecognitionService)
    {
        $this->faceRecognitionService = $faceRecognitionService;
    }

    /**
     * Show registration form
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Handle user registration with face recognition
     */
    public function register(Request $request)
    {
        // Check if user with this ID number already exists
        // REGISTRATION ONLY WORKS IF ID NUMBER EXISTS IN DATABASE (from ID card scan)
        $existingUser = User::where('id_number', $request->input('id_number'))->first();
        
        // If user doesn't exist, registration is not allowed
        if (!$existingUser) {
            return response()->json([
                'success' => false,
                'message' => 'This ID number is not registered in our system. Please contact the administration to have your ID card scanned first.',
            ], 422);
        }
        
        // Build validation rules - user exists, so we're updating authentication fields
        $rules = [
            'id_number' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $existingUser->id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $existingUser->id,
            'password' => 'required|string|min:8|confirmed',
            'face_image' => 'required|string', // Base64 encoded face image
        ];

        $validated = $request->validate($rules);
        
        // User exists - merge authentication data into existing record
        // IMPORTANT: Preserve all existing ID card data (surname, father_name, etc.)
        // Only update/add authentication fields (username, email, password, face_image)
        
        Log::info('ID number exists - Merging registration data into existing user ID: ' . $existingUser->id);
        Log::info('Existing user has ID card data: ' . ($existingUser->surname ? 'YES' : 'NO'));
        
        // Check if they have a face image - verify it matches
        if ($existingUser->face_image) {
            // Compare the new face with the existing one
            // STRICT threshold for security
            $isMatch = $this->faceRecognitionService->verifyFace(
                $validated['face_image'],
                $existingUser->face_image,
                0.75 // 75% similarity threshold (STRICT)
            );

            if (!$isMatch) {
                Log::warning('Face verification failed for existing user ID: ' . $existingUser->id);
                return response()->json([
                    'success' => false,
                    'message' => 'Face does not match the existing record for this ID number.',
                ], 422);
            }
        }

        // Update existing user - ONLY authentication fields, preserve all ID card data
        // This ensures all data stays in ONE record
        $updateData = [
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ];
        
        // Only update name if it's empty or default (preserve name from ID card if exists)
        if (empty($existingUser->name) || ($existingUser->name === $existingUser->username && !empty($existingUser->surname))) {
            // Keep existing name from ID card, or use username if no ID card data
            if (empty($existingUser->surname)) {
                $updateData['name'] = $validated['username'];
            }
        }
        
        $existingUser->update($updateData);
        Log::info('Updated authentication fields - Preserved ID card data (surname, father_name, mother_name, etc.)');

        // Save new face_image (authentication image) - separate from ID card image
        $faceImagePath = $this->faceRecognitionService->saveFaceImageDirectly($validated['face_image']);
        if ($faceImagePath) {
            // Delete old face_image if exists (but keep ID card image separate)
            if ($existingUser->face_image && file_exists(storage_path('app/public/' . $existingUser->face_image))) {
                unlink(storage_path('app/public/' . $existingUser->face_image));
            }
            $existingUser->face_image = $faceImagePath;
            $existingUser->save();
            
            Log::info('Updated face_image (authentication) - ID card image preserved separately');
            
            // Also store in user_face_images table (multi-angle support)
            $existingFront = $existingUser->faceImages()->where('angle', 'front')->first();
            if ($existingFront) {
                // Delete old front image file
                if (file_exists(storage_path('app/public/' . $existingFront->image_path))) {
                    unlink(storage_path('app/public/' . $existingFront->image_path));
                }
                $existingFront->update(['image_path' => $faceImagePath]);
            } else {
                // Create new front angle entry
                UserFaceImage::create([
                    'user_id' => $existingUser->id,
                    'image_path' => $faceImagePath,
                    'angle' => 'front',
                ]);
            }
        }

        // Ensure user has citizen role
        $citizenRole = Role::where('slug', 'citizen')->first();
        if ($citizenRole && !$existingUser->hasRole('citizen')) {
            $existingUser->roles()->attach($citizenRole->id);
            Log::info('Assigned citizen role to existing user');
        }

        // Login the user
        Auth::login($existingUser);
        
        Log::info('Successfully merged registration data into existing user - All data in ONE record');

        return response()->json([
            'success' => true,
            'message' => 'Registration successful. Your account has been activated.',
            'user' => $existingUser,
        ]);
    }

    /**
     * Show login form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle face-based login
     */
    public function login(Request $request)
    {
        // LOG: Login attempt started
        Log::info('=== LOGIN ATTEMPT STARTED ===');
        Log::info('Request data received - ID Number: ' . ($request->input('id_number') ?? 'MISSING'));
        Log::info('Face image present: ' . ($request->has('face_image') ? 'YES (' . strlen($request->input('face_image')) . ' chars)' : 'NO'));
        
        $validated = $request->validate([
            'id_number' => 'required|string',
            'face_image' => 'required|string|min:100', // Base64 encoded face image (must be at least 100 chars)
        ]);

        Log::info('Validation passed - ID Number: ' . $validated['id_number']);

        // CRITICAL SECURITY: Validate that face_image is actually a valid base64 image
        $faceImage = $validated['face_image'];
        Log::info('Face image length: ' . strlen($faceImage));
        
        if (!preg_match('/^data:image\/(jpeg|jpg|png);base64,/', $faceImage)) {
            // Try to detect if it's base64 without prefix
            if (!base64_decode($faceImage, true)) {
                Log::error('SECURITY ALERT: Invalid face image format in login attempt');
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid face image format. Please capture your face again.',
                ], 422);
            }
            Log::info('Face image is base64 without prefix - accepted');
        } else {
            Log::info('Face image has valid data URI prefix');
        }

        // Find user by ID number
        Log::info('Searching for user with ID number: ' . $validated['id_number']);
        $user = User::where('id_number', $validated['id_number'])->first();

        if (!$user) {
            Log::warning('Login failed - User not found for ID number: ' . $validated['id_number']);
            return response()->json([
                'success' => false,
                'message' => 'No account found with this ID number.',
            ], 404);
        }

        Log::info('User found - ID: ' . $user->id . ', Username: ' . $user->username);

        // Get all face images for this user (multi-angle support)
        $faceImages = $user->faceImages()->pluck('image_path')->toArray();
        Log::info('Face images from user_face_images table: ' . count($faceImages));
        
        // Fallback to old face_image field for backward compatibility
        if (empty($faceImages) && $user->face_image) {
            Log::info('Using fallback face_image field');
            $faceImages = [$user->face_image];
        }
        
        Log::info('Total face images to compare against: ' . count($faceImages));
        
        if (empty($faceImages)) {
            Log::warning('Login failed - No face images found for user ID: ' . $user->id);
            return response()->json([
                'success' => false,
                'message' => 'Face recognition not set up for this account. Please register first.',
            ], 422);
        }

        // CRITICAL SECURITY: Verify face against all stored angles
        // Using VERY strict threshold (80% minimum) to prevent unauthorized access
        Log::info('Starting face verification - Threshold: 0.80 (80%)');
        Log::info('Calling verifyFace method...');
        
        $isMatch = $this->faceRecognitionService->verifyFace(
            $validated['face_image'],
            $faceImages, // Array of all face images from different angles
            0.80 // 80% similarity threshold (VERY STRICT for security)
        );
        
        Log::info('Face verification completed - Result: ' . ($isMatch ? 'TRUE (MATCH)' : 'FALSE (NO MATCH)'));
        Log::warning('Face verification attempt for user ' . $user->id . ' (ID: ' . $user->id_number . ') - Compared against ' . count($faceImages) . ' angles - Result: ' . ($isMatch ? 'MATCH' : 'NO MATCH'));
        
        // ADDITIONAL SECURITY: Double-check that verification actually ran
        if ($isMatch === null) {
            Log::error('CRITICAL SECURITY ERROR: Face verification returned null - rejecting login');
            $isMatch = false;
        }

        if (!$isMatch) {
            // Log failed attempt for security monitoring
            Log::warning('SECURITY ALERT: Failed face verification attempt for user ID: ' . $user->id . ' (ID Number: ' . $user->id_number . ')');
            Log::info('=== LOGIN ATTEMPT FAILED ===');
            
            return response()->json([
                'success' => false,
                'message' => 'Face recognition failed. The captured face does not match the registered face. Please ensure you are using the correct account and try again.',
            ], 401);
        }

        // Login the user
        Log::info('Face verification passed - Logging in user ID: ' . $user->id);
        Auth::login($user, $request->has('remember'));
        Log::info('User logged in successfully');
        Log::info('=== LOGIN ATTEMPT SUCCESSFUL ===');

        return response()->json([
            'success' => true,
            'message' => 'Login successful.',
            'user' => $user,
        ]);
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Check if ID number exists (for frontend validation)
     */
    public function checkIdNumber(Request $request)
    {
        $idNumber = $request->input('id_number');
        
        if (!$idNumber) {
            return response()->json([
                'exists' => false,
            ]);
        }

        $user = User::where('id_number', $idNumber)->first();
        
        return response()->json([
            'exists' => $user !== null,
            'has_face_image' => $user && $user->face_image !== null,
        ]);
    }
}
