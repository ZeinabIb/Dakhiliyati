<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class FaceVerificationService
{
    /**
     * Verify if uploaded photo matches user's profile photo.
     * This service integrates with a Flask/DeepSeek API for face comparison.
     *
     * @param User $user
     * @param string $uploadedPhotoPath Path to the uploaded photo
     * @return array
     */
    public function verifyFace(User $user, string $uploadedPhotoPath): array
    {
        try {
            // Get user's profile photo
            $profilePhotoPath = $user->face_image;
            
            if (!$profilePhotoPath) {
                return [
                    'success' => false,
                    'message' => 'User does not have a profile photo registered.',
                    'match' => false,
                ];
            }

            // Read the uploaded photo
            if (!Storage::exists($uploadedPhotoPath)) {
                return [
                    'success' => false,
                    'message' => 'Uploaded photo not found.',
                    'match' => false,
                ];
            }

            $uploadedPhotoContent = Storage::get($uploadedPhotoPath);
            $uploadedPhotoBase64 = base64_encode($uploadedPhotoContent);

            // Read the profile photo
            $profilePhotoContent = null;
            if (Storage::exists($profilePhotoPath)) {
                $profilePhotoContent = Storage::get($profilePhotoPath);
            } elseif (filter_var($profilePhotoPath, FILTER_VALIDATE_URL)) {
                // If it's a URL, fetch it
                $response = Http::get($profilePhotoPath);
                if ($response->successful()) {
                    $profilePhotoContent = $response->body();
                }
            } else {
                // If it's base64 encoded
                $profilePhotoContent = base64_decode($profilePhotoPath);
            }

            if (!$profilePhotoContent) {
                return [
                    'success' => false,
                    'message' => 'Profile photo not found.',
                    'match' => false,
                ];
            }

            $profilePhotoBase64 = base64_encode($profilePhotoContent);

            // Call Flask/DeepSeek API for face comparison
            $apiUrl = config('services.face_verification.url', 'http://localhost:5000/verify-face');
            
            $response = Http::timeout(30)->post($apiUrl, [
                'profile_image' => $profilePhotoBase64,
                'uploaded_image' => $uploadedPhotoBase64,
            ]);

            if ($response->successful()) {
                $result = $response->json();
                
                Log::info('Face verification result', [
                    'user_id' => $user->id,
                    'match' => $result['match'] ?? false,
                    'confidence' => $result['confidence'] ?? 0,
                ]);

                return [
                    'success' => true,
                    'match' => $result['match'] ?? false,
                    'confidence' => $result['confidence'] ?? 0,
                    'message' => $result['match'] ? 'Face verification successful.' : 'Face does not match profile photo.',
                ];
            }

            // If API call fails, fallback to basic validation
            Log::warning('Face verification API failed', [
                'user_id' => $user->id,
                'status' => $response->status(),
            ]);

            return [
                'success' => false,
                'message' => 'Face verification service is temporarily unavailable. Please try again later.',
                'match' => false,
            ];

        } catch (\Exception $e) {
            Log::error('Face verification error', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'An error occurred during face verification.',
                'match' => false,
            ];
        }
    }

    /**
     * Verify face without API call (for testing/development).
     * This is a simple fallback that always returns true if both images exist.
     */
    public function verifyFaceSimple(User $user, string $uploadedPhotoPath): array
    {
        $profilePhotoPath = $user->face_image;
        
        if (!$profilePhotoPath || !Storage::exists($uploadedPhotoPath)) {
            return [
                'success' => false,
                'message' => 'Photos not found.',
                'match' => false,
            ];
        }

        // In development, we can skip actual verification
        // In production, this should always use the API
        if (config('app.env') === 'local') {
            return [
                'success' => true,
                'match' => true,
                'confidence' => 0.95,
                'message' => 'Face verification successful (development mode).',
            ];
        }

        return [
            'success' => false,
            'message' => 'Face verification is required.',
            'match' => false,
        ];
    }
}

