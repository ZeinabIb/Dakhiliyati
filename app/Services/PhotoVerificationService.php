<?php

namespace App\Services;

use App\Models\User;
use App\Services\FaceRecognitionService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PhotoVerificationService
{
    /**
     * Flask/DeepSeek API endpoint for face verification
     * This should be configured in your .env file
     */
    private string $apiEndpoint;
    private FaceRecognitionService $faceRecognitionService;

    public function __construct(FaceRecognitionService $faceRecognitionService)
    {
        $this->apiEndpoint = config('services.photo_verification.endpoint', 'http://localhost:5000/api/verify-face');
        $this->faceRecognitionService = $faceRecognitionService;
    }

    /**
     * Verify if uploaded photo matches user's profile photo.
     * Uses Flask/DeepSeek AI API as PRIMARY and REQUIRED method.
     * Compares against ALL saved images (face_image, image field, and faceImages).
     *
     * @param User $user
     * @param string $uploadedPhotoPath Base64 encoded image
     * @return array ['verified' => bool, 'confidence' => float, 'message' => string]
     */
    public function verifyPhoto(User $user, string $uploadedPhotoPath): array
    {
        try {
            // Get ALL user's saved images from database
            $savedImages = $this->getAllUserImages($user);

            if (empty($savedImages)) {
                return [
                    'verified' => false,
                    'confidence' => 0.0,
                    'message' => 'No saved images found in database. Please upload a photo first.',
                ];
            }

            // Ensure uploaded photo is base64 encoded
            $uploadedPhotoBase64 = $uploadedPhotoPath;
            if (!str_starts_with($uploadedPhotoPath, 'data:image')) {
                // If it's a file path, convert to base64
                $fullPath = storage_path('app/public/' . $uploadedPhotoPath);
                if (file_exists($fullPath)) {
                    $imageData = file_get_contents($fullPath);
                    $uploadedPhotoBase64 = 'data:image/jpeg;base64,' . base64_encode($imageData);
                } else {
                    return [
                        'verified' => false,
                        'confidence' => 0.0,
                        'message' => 'Uploaded photo file not found.',
                    ];
                }
            }

            // Try to verify against each saved image using Flask API
            $maxConfidence = 0.0;
            $bestMatch = false;
            $allResults = [];
            $apiAvailable = false;

            foreach ($savedImages as $index => $savedImage) {
                try {
                    // Prepare data for Flask API
                    // Flask expects base64 images (without data:image prefix for the API)
                    $profilePhotoBase64 = $savedImage;
                    $uploadedPhotoBase64Clean = $uploadedPhotoBase64;
                    
                    // Remove data:image prefix if present (Flask may want raw base64)
                    if (str_starts_with($profilePhotoBase64, 'data:image')) {
                        $profilePhotoBase64 = substr($profilePhotoBase64, strpos($profilePhotoBase64, ',') + 1);
                    }
                    if (str_starts_with($uploadedPhotoBase64Clean, 'data:image')) {
                        $uploadedPhotoBase64Clean = substr($uploadedPhotoBase64Clean, strpos($uploadedPhotoBase64Clean, ',') + 1);
                    }

                    $requestData = [
                        'profile_photo' => $profilePhotoBase64,
                        'uploaded_photo' => $uploadedPhotoBase64Clean,
                    ];

                    Log::info('Calling Flask API for face verification', [
                        'user_id' => $user->id,
                        'image_index' => $index,
                        'endpoint' => $this->apiEndpoint,
                    ]);

                    // Call Flask/DeepSeek API
                    $response = Http::timeout(30)
                        ->post($this->apiEndpoint, $requestData);

                    if ($response->successful()) {
                        $apiAvailable = true;
                        $data = $response->json();
                        
                        $verified = $data['verified'] ?? false;
                        $confidence = (float) ($data['confidence'] ?? 0.0);
                        $hasFace = $data['has_face'] ?? true; // Assume has face if not specified
                        $message = $data['message'] ?? '';
                        
                        Log::info('Flask API response', [
                            'user_id' => $user->id,
                            'verified' => $verified,
                            'confidence' => $confidence,
                            'has_face' => $hasFace,
                            'message' => $message,
                        ]);
                        
                        // CRITICAL: If Flask says no face detected, reject immediately
                        if (isset($data['has_face']) && $hasFace === false) {
                            Log::error('SECURITY ALERT: Flask API detected no face in uploaded image', [
                                'user_id' => $user->id,
                            ]);
                            return [
                                'verified' => false,
                                'confidence' => 0.0,
                                'message' => 'The uploaded image does not contain a detectable face. Please upload a clear photo of yourself.',
                            ];
                        }
                        
                        $allResults[] = [
                            'verified' => $verified,
                            'confidence' => $confidence,
                            'has_face' => $hasFace,
                            'image_index' => $index,
                        ];

                        // Track the best match
                        // Accept if Flask explicitly verified OR confidence is reasonably high (60%+)
                        // 60% allows for same person with different angles/lighting while maintaining security
                        $confidenceThreshold = 0.60;
                        $isMatch = $verified || ($confidence >= $confidenceThreshold && $confidence > 0);
                        
                        if ($isMatch && $confidence > $maxConfidence) {
                            $maxConfidence = $confidence;
                            $bestMatch = true;
                        } elseif (!$isMatch && $confidence > $maxConfidence) {
                            // Track confidence even if not verified
                            $maxConfidence = $confidence;
                        }
                    } else {
                        Log::warning('Flask API error for image ' . $index, [
                            'status' => $response->status(),
                            'body' => substr($response->body(), 0, 500),
                            'user_id' => $user->id,
                        ]);
                    }
                } catch (\Exception $apiException) {
                    Log::error('Exception calling Flask API', [
                        'error' => $apiException->getMessage(),
                        'user_id' => $user->id,
                        'image_index' => $index,
                    ]);
                }
            }

            // CRITICAL SECURITY: Flask API is REQUIRED - no fallbacks
            if (!$apiAvailable) {
                Log::error('SECURITY ALERT: Flask API is unavailable - REJECTING upload for security', [
                    'user_id' => $user->id,
                    'endpoint' => $this->apiEndpoint,
                ]);
                return [
                    'verified' => false,
                    'confidence' => 0.0,
                    'message' => 'Face verification service is temporarily unavailable. Please ensure the Flask API is running and try again later.',
                ];
            }

            // Accept if Flask verified OR confidence is reasonably high (60%+)
            // 60% allows for same person with different angles/lighting while maintaining security
            $confidenceThreshold = 0.60;
            
            // If we got at least one match (either Flask verified OR confidence >= 60%)
            if ($bestMatch && $maxConfidence >= $confidenceThreshold) {
                Log::info('Flask API verification succeeded (confidence threshold)', [
                    'user_id' => $user->id,
                    'confidence' => $maxConfidence,
                    'threshold_used' => $confidenceThreshold,
                ]);
                return [
                    'verified' => true,
                    'confidence' => $maxConfidence,
                    'message' => 'Photo verified successfully. Confidence: ' . number_format($maxConfidence * 100, 1) . '%',
                ];
            }
            
            // If all Flask API calls returned but no match (confidence too low)
            Log::warning('Flask API verification failed - confidence too low', [
                'user_id' => $user->id,
                'max_confidence' => $maxConfidence,
                'threshold_required' => $confidenceThreshold,
                'results_count' => count($allResults),
            ]);
            
            // Provide helpful message based on confidence level
            if ($maxConfidence > 0 && $maxConfidence < $confidenceThreshold) {
                $message = 'Photo verification confidence too low (' . number_format($maxConfidence * 100, 1) . '%). Please upload a clearer photo with better lighting and a similar angle to your registered face.';
            } else {
                $message = 'Uploaded photo does not match your registered face. Please ensure you are uploading a clear photo of yourself.';
            }
            
            return [
                'verified' => false,
                'confidence' => $maxConfidence,
                'message' => $message,
            ];
            
        } catch (\Exception $e) {
            Log::error('Photo verification exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => $user->id,
            ]);

            // SECURITY: On any error, reject - Flask API is required
            return [
                'verified' => false,
                'confidence' => 0.0,
                'message' => 'An error occurred during photo verification. Please try again.',
            ];
        }
    }

    /**
     * Get user's profile photo (from face_image or faceImages).
     * Kept for backward compatibility.
     */
    private function getUserProfilePhoto(User $user): ?string
    {
        $allImages = $this->getAllUserImages($user);
        return !empty($allImages) ? $allImages[0] : null;
    }

    /**
     * Get ALL user's saved images from database.
     * Checks: face_image, image field, and all faceImages.
     *
     * @param User $user
     * @return array Array of base64 encoded images
     */
    private function getAllUserImages(User $user): array
    {
        $images = [];

        // 1. Try to get from face_image field
        if ($user->face_image) {
            if (str_starts_with($user->face_image, 'data:image')) {
                $images[] = $user->face_image;
            } else {
                // Try Storage first, then direct file system check
                $filePath = $user->face_image;
                $fullPath = storage_path('app/public/' . $filePath);
                
                // Try using public disk first
                if (Storage::disk('public')->exists($filePath)) {
                    $imageData = Storage::disk('public')->get($filePath);
                    $images[] = 'data:image/jpeg;base64,' . base64_encode($imageData);
                } elseif (file_exists($fullPath)) {
                    // Fallback to direct file system check
                    $imageData = file_get_contents($fullPath);
                    $images[] = 'data:image/jpeg;base64,' . base64_encode($imageData);
                }
            }
        }

        // 2. Try to get from image field (ID card photo)
        if ($user->image) {
            if (str_starts_with($user->image, 'data:image')) {
                $images[] = $user->image;
            } else {
                $filePath = $user->image;
                $fullPath = storage_path('app/public/' . $filePath);
                
                // Try using public disk first
                if (Storage::disk('public')->exists($filePath)) {
                    $imageData = Storage::disk('public')->get($filePath);
                    $images[] = 'data:image/jpeg;base64,' . base64_encode($imageData);
                } elseif (file_exists($fullPath)) {
                    // Fallback to direct file system check
                    $imageData = file_get_contents($fullPath);
                    $images[] = 'data:image/jpeg;base64,' . base64_encode($imageData);
                }
            }
        }

        // 3. Get all faceImages from relationship
        $faceImages = $user->faceImages()->get();
        foreach ($faceImages as $faceImage) {
            if ($faceImage->image_path) {
                if (str_starts_with($faceImage->image_path, 'data:image')) {
                    $base64Image = $faceImage->image_path;
                } else {
                    $filePath = $faceImage->image_path;
                    $fullPath = storage_path('app/public/' . $filePath);
                    
                    // Try using public disk first
                    if (Storage::disk('public')->exists($filePath)) {
                        $imageData = Storage::disk('public')->get($filePath);
                        $base64Image = 'data:image/jpeg;base64,' . base64_encode($imageData);
                    } elseif (file_exists($fullPath)) {
                        // Fallback to direct file system check
                        $imageData = file_get_contents($fullPath);
                        $base64Image = 'data:image/jpeg;base64,' . base64_encode($imageData);
                    } else {
                        continue; // Skip if file doesn't exist
                    }
                }
                
                // Avoid duplicates
                if (!in_array($base64Image, $images)) {
                    $images[] = $base64Image;
                }
            }
        }

        Log::info('Found ' . count($images) . ' saved images for user', [
            'user_id' => $user->id,
            'has_face_image' => !empty($user->face_image),
            'has_image' => !empty($user->image),
            'face_images_count' => $faceImages->count(),
        ]);

        return $images;
    }

    /**
     * Save uploaded photo temporarily for verification.
     *
     * @param string $base64Image Base64 encoded image
     * @return string Path to saved file
     */
    public function saveUploadedPhoto(string $base64Image): string
    {
        // Extract base64 data
        if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $matches)) {
            $imageData = substr($base64Image, strpos($base64Image, ',') + 1);
            $extension = $matches[1];
        } else {
            $imageData = $base64Image;
            $extension = 'jpg';
        }

        $decodedImage = base64_decode($imageData);
        $filename = 'temp_photos/' . uniqid() . '.' . $extension;
        
        Storage::put($filename, $decodedImage);

        return $filename;
    }

    /**
     * Clean up temporary photo files.
     */
    public function cleanupTempPhoto(string $filePath): void
    {
        if (Storage::exists($filePath) && str_starts_with($filePath, 'temp_photos/')) {
            Storage::delete($filePath);
        }
    }
}

