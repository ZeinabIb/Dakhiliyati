<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Services\PhotoVerificationService;
use App\Services\FaceRecognitionService;
use App\Models\UserFaceImage;

class ProfileController extends FrontendController
{
    protected $photoVerificationService;
    protected $faceRecognitionService;

    public function __construct(
        PhotoVerificationService $photoVerificationService,
        FaceRecognitionService $faceRecognitionService
    ) {
        $this->photoVerificationService = $photoVerificationService;
        $this->faceRecognitionService = $faceRecognitionService;
    }

    /**
     * Display user profile.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get profile photo
        $profilePhoto = null;
        if ($user->profile_photo) {
            if (str_starts_with($user->profile_photo, 'data:image')) {
                $profilePhoto = $user->profile_photo;
            } elseif (Storage::disk('public')->exists($user->profile_photo)) {
                $imageData = Storage::disk('public')->get($user->profile_photo);
                $profilePhoto = 'data:image/jpeg;base64,' . base64_encode($imageData);
            } elseif (file_exists(storage_path('app/public/' . $user->profile_photo))) {
                $imageData = file_get_contents(storage_path('app/public/' . $user->profile_photo));
                $profilePhoto = 'data:image/jpeg;base64,' . base64_encode($imageData);
            }
        }
        
        // Get face_image for comparison
        $faceImage = null;
        if ($user->face_image) {
            if (str_starts_with($user->face_image, 'data:image')) {
                $faceImage = $user->face_image;
            } elseif (Storage::disk('public')->exists($user->face_image)) {
                $imageData = Storage::disk('public')->get($user->face_image);
                $faceImage = 'data:image/jpeg;base64,' . base64_encode($imageData);
            } elseif (file_exists(storage_path('app/public/' . $user->face_image))) {
                $imageData = file_get_contents(storage_path('app/public/' . $user->face_image));
                $faceImage = 'data:image/jpeg;base64,' . base64_encode($imageData);
            }
        }
        
        return view('frontend.profile.index', compact('user', 'profilePhoto', 'faceImage'));
    }

    /**
     * Update user profile.
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'place_of_residence' => 'nullable|string|max:255',
            'street' => 'nullable|string|max:255',
            'building' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'profile_photo' => 'nullable|string', // Base64 encoded image
        ]);
        
        // Handle profile photo upload and verification
        if (!empty($validated['profile_photo'])) {
            // Get user's face_image for comparison
            $faceImage = null;
            if ($user->face_image) {
                if (str_starts_with($user->face_image, 'data:image')) {
                    $faceImage = $user->face_image;
                } elseif (Storage::disk('public')->exists($user->face_image)) {
                    $imageData = Storage::disk('public')->get($user->face_image);
                    $faceImage = 'data:image/jpeg;base64,' . base64_encode($imageData);
                } elseif (file_exists(storage_path('app/public/' . $user->face_image))) {
                    $imageData = file_get_contents(storage_path('app/public/' . $user->face_image));
                    $faceImage = 'data:image/jpeg;base64,' . base64_encode($imageData);
                }
            }
            
            // If user has face_image, verify the uploaded photo matches using Flask API
            if ($faceImage) {
                try {
                    $verificationResult = $this->photoVerificationService->verifyPhoto($user, $validated['profile_photo']);
                    
                    if (!$verificationResult['verified']) {
                        // Log the verification failure
                        Log::error('Flask API verification failed', [
                            'user_id' => $user->id,
                            'confidence' => $verificationResult['confidence'] ?? 0,
                            'message' => $verificationResult['message'] ?? 'Unknown error',
                        ]);
                        
                        // REJECT - Flask API is the only method, no fallbacks
                        return back()->withErrors([
                            'profile_photo' => $verificationResult['message'] ?? 'Profile photo verification failed. The uploaded photo does not match your registered face.',
                        ])->withInput();
                    } else {
                        Log::info('Flask API verification succeeded', [
                            'user_id' => $user->id,
                            'confidence' => $verificationResult['confidence'] ?? 0,
                        ]);
                    }
                } catch (\Exception $e) {
                    // On any exception, reject - Flask API is required
                    Log::error('Flask API verification exception', [
                        'user_id' => $user->id,
                        'error' => $e->getMessage(),
                    ]);
                    return back()->withErrors([
                        'profile_photo' => 'An error occurred during photo verification. Please ensure the Flask API is running and try again.',
                    ])->withInput();
                }
            }
            
            // Save profile photo
            $profilePhotoPath = $this->faceRecognitionService->saveFaceImageDirectly($validated['profile_photo']);
            if ($profilePhotoPath) {
                // Delete old profile photo if exists
                if ($user->profile_photo && file_exists(storage_path('app/public/' . $user->profile_photo))) {
                    unlink(storage_path('app/public/' . $user->profile_photo));
                }
                $validated['profile_photo'] = $profilePhotoPath;
            } else {
                unset($validated['profile_photo']);
            }
        } else {
            unset($validated['profile_photo']);
        }
        
        // Set default country if not provided
        if (empty($validated['country'])) {
            $validated['country'] = 'Lebanon';
        }
        
        // Update user
        $user->update($validated);
        
        Log::info('Profile updated', ['user_id' => $user->id]);
        
        return redirect()->route('frontend.profile')
            ->with('success', 'Profile updated successfully.');
    }
}

