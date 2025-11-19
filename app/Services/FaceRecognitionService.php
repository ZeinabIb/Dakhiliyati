<?php

namespace App\Services;

use Google\Cloud\Vision\V1\Client\ImageAnnotatorClient;
use Google\Cloud\Vision\V1\Image;
use Google\Cloud\Vision\V1\AnnotateImageRequest;
use Google\Cloud\Vision\V1\Feature;
use Google\Cloud\Vision\V1\Feature\Type;
use Google\Cloud\Vision\V1\BatchAnnotateImagesRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class FaceRecognitionService
{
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

    /**
     * Extract and save face image from base64 data
     *
     * @param string $base64Image
     * @return string|null Path to saved face image
     */
    public function extractAndSaveFace(string $base64Image): ?string
    {
        try {
            // Decode base64 image
            $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64Image));
            if (!$imageData) {
                Log::warning('Failed to decode base64 image');
                return null;
            }

            // Get credentials
            $credentials = $this->getCredentials();
            if (!$credentials) {
                Log::warning('Google Cloud credentials not found');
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
                            Log::warning('GD extension not available. Cannot extract face image.');
                            $imageAnnotator->close();
                            return null;
                        }

                        // Load original image
                        $originalImage = imagecreatefromstring($imageData);
                        if (!$originalImage) {
                            Log::warning('Failed to create image from string');
                            $imageAnnotator->close();
                            return null;
                        }

                        // Get image dimensions
                        $width = imagesx($originalImage);
                        $height = imagesy($originalImage);

                        // Calculate crop coordinates (add padding)
                        $padding = 30;
                        $cropX = max(0, $x1 - $padding);
                        $cropY = max(0, $y1 - $padding);
                        $cropWidth = min($width - $cropX, $x2 - $x1 + ($padding * 2));
                        $cropHeight = min($height - $cropY, $y2 - $y1 + ($padding * 2));

                        // Create cropped image
                        $croppedImage = imagecrop($originalImage, [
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

                            imagejpeg($croppedImage, $path, 90);
                            imagedestroy($croppedImage);
                            imagedestroy($originalImage);

                            $imageAnnotator->close();

                            return $filename;
                        }

                        imagedestroy($originalImage);
                    }
                } else {
                    Log::warning('No faces detected in image');
                }
            }

            $imageAnnotator->close();
        } catch (\Exception $e) {
            Log::error('Face extraction error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Save face image directly without face detection (for registration)
     * This is used when we trust the user has captured their face correctly
     *
     * @param string $base64Image
     * @return string|null Path to saved face image
     */
    public function saveFaceImageDirectly(string $base64Image): ?string
    {
        try {
            // Decode base64 image
            $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64Image));
            if (!$imageData) {
                Log::warning('Failed to decode base64 image');
                return null;
            }

            // Check if GD extension is available
            if (!function_exists('imagecreatefromstring')) {
                Log::warning('GD extension not available. Cannot save face image.');
                return null;
            }

            // Load image to verify it's valid
            $originalImage = imagecreatefromstring($imageData);
            if (!$originalImage) {
                Log::warning('Failed to create image from string');
                return null;
            }

            // Get image dimensions
            $width = imagesx($originalImage);
            $height = imagesy($originalImage);

            // Save image directly (no cropping needed for registration)
            $filename = 'faces/' . uniqid() . '_' . time() . '.jpg';
            $path = storage_path('app/public/' . $filename);
            
            // Create directory if it doesn't exist
            if (!file_exists(dirname($path))) {
                mkdir(dirname($path), 0755, true);
            }

            // Save the image
            imagejpeg($originalImage, $path, 90);
            imagedestroy($originalImage);

            Log::info('Face image saved directly: ' . $filename);
            return $filename;
        } catch (\Exception $e) {
            Log::error('Face image save error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Compare two face images using Google Cloud Vision
     * Returns similarity score (0-1, where 1 is identical)
     *
     * @param string $faceImage1Path Path to first face image
     * @param string $faceImage2Path Path to second face image
     * @return float Similarity score between 0 and 1
     */
    public function compareFaces(string $faceImage1Path, string $faceImage2Path): float
    {
        try {
            $credentials = $this->getCredentials();
            if (!$credentials) {
                Log::warning('Google Cloud credentials not found');
                return 0.0;
            }

            // Read image files
            $image1Data = file_get_contents(storage_path('app/public/' . $faceImage1Path));
            $image2Data = file_get_contents(storage_path('app/public/' . $faceImage2Path));

            if (!$image1Data || !$image2Data) {
                Log::warning('Failed to read face images for comparison');
                return 0.0;
            }

            $imageAnnotator = new ImageAnnotatorClient([
                'credentials' => $credentials
            ]);

            // Detect faces in both images
            $face1 = $this->detectFace($imageAnnotator, $image1Data);
            $face2 = $this->detectFace($imageAnnotator, $image2Data);

            $imageAnnotator->close();

            if (!$face1 || !$face2) {
                Log::warning('Could not detect faces in one or both images');
                return 0.0;
            }

            // Compare face landmarks and features
            $similarity = $this->calculateSimilarity($face1, $face2);

            return $similarity;
        } catch (\Exception $e) {
            Log::error('Face comparison error: ' . $e->getMessage());
            return 0.0;
        }
    }

    /**
     * Detect face in image and return face annotation
     */
    private function detectFace(ImageAnnotatorClient $client, string $imageData)
    {
        $image = new Image();
        $image->setContent($imageData);

        $feature = new Feature();
        $feature->setType(Type::FACE_DETECTION);

        $annotateRequest = new AnnotateImageRequest();
        $annotateRequest->setImage($image);
        $annotateRequest->setFeatures([$feature]);

        $batchRequest = new BatchAnnotateImagesRequest();
        $batchRequest->setRequests([$annotateRequest]);

        $response = $client->batchAnnotateImages($batchRequest);
        $responses = $response->getResponses();

        if ($responses && count($responses) > 0) {
            $firstResponse = $responses[0];
            $faces = $firstResponse->getFaceAnnotations();

            if ($faces && count($faces) > 0) {
                return $faces[0];
            }
        }

        return null;
    }

    /**
     * Calculate similarity between two face annotations
     * Uses face landmarks and detection confidence
     */
    private function calculateSimilarity($face1, $face2): float
    {
        // Get face landmarks
        $landmarks1 = $face1->getLandmarks();
        $landmarks2 = $face2->getLandmarks();

        if (!$landmarks1 || !$landmarks2 || count($landmarks1) === 0 || count($landmarks2) === 0) {
            return 0.0;
        }

        // Get detection confidence
        $confidence1 = $face1->getDetectionConfidence();
        $confidence2 = $face2->getDetectionConfidence();

        // If either face has low confidence, return lower similarity
        if ($confidence1 < 0.5 || $confidence2 < 0.5) {
            return 0.0;
        }

        // Calculate distance between corresponding landmarks
        $totalDistance = 0;
        $landmarkCount = min(count($landmarks1), count($landmarks2));

        for ($i = 0; $i < $landmarkCount; $i++) {
            $pos1 = $landmarks1[$i]->getPosition();
            $pos2 = $landmarks2[$i]->getPosition();

            $distance = sqrt(
                pow($pos1->getX() - $pos2->getX(), 2) +
                pow($pos1->getY() - $pos2->getY(), 2)
            );

            $totalDistance += $distance;
        }

        // Normalize distance to similarity score (0-1)
        // Lower distance = higher similarity
        $avgDistance = $totalDistance / $landmarkCount;
        $similarity = max(0, 1 - ($avgDistance / 100)); // Adjust divisor based on typical distances

        // Factor in detection confidence
        $similarity = $similarity * (($confidence1 + $confidence2) / 2);

        return min(1.0, max(0.0, $similarity));
    }

    /**
     * Verify if a captured face matches any of the stored face images (multi-angle comparison)
     *
     * @param string $capturedFaceBase64 Base64 encoded captured face
     * @param array|string $storedFacePaths Array of stored face image paths, or single path string
     * @param float $threshold Similarity threshold (default 0.75 - STRICT for security)
     * @return bool
     */
    public function verifyFace(string $capturedFaceBase64, $storedFacePaths, float $threshold = 0.75): bool
    {
        Log::info('=== verifyFace METHOD CALLED ===');
        Log::info('Captured face length: ' . strlen($capturedFaceBase64));
        Log::info('Threshold: ' . $threshold);
        Log::info('Stored face paths type: ' . gettype($storedFacePaths));
        
        try {
            // Normalize to array
            if (is_string($storedFacePaths)) {
                $storedFacePaths = [$storedFacePaths];
            }
            
            Log::info('Number of stored face paths: ' . count($storedFacePaths));
            
            if (empty($storedFacePaths)) {
                Log::warning('No stored face images provided for verification');
                return false;
            }

            // CRITICAL SECURITY: First verify the uploaded image contains a FACE
            Log::info('Checking if uploaded image contains a face...');
            $hasFace = $this->detectFaceInBase64($capturedFaceBase64);
            
            if (!$hasFace) {
                Log::error('SECURITY ALERT: Uploaded image does not contain a detectable face - REJECTING');
                return false;
            }
            
            Log::info('Face detected in uploaded image - proceeding with verification');
            
            // Save the captured face directly
            Log::info('Saving captured face image...');
            $tempFacePath = $this->saveFaceImageDirectly($capturedFaceBase64);
            
            if (!$tempFacePath) {
                Log::warning('Failed to save captured face for verification');
                return false;
            }
            
            Log::info('Captured face saved to: ' . $tempFacePath);

            $maxSimilarity = 0.0;
            $bestMatchPath = null;

            Log::info('Starting comparison loop against ' . count($storedFacePaths) . ' stored face images');

            // Compare against all stored face images (multiple angles)
            foreach ($storedFacePaths as $index => $storedFacePath) {
                if (empty($storedFacePath)) {
                    Log::warning('Skipping empty stored face path at index ' . $index);
                    continue;
                }

                Log::info('Comparing against stored face ' . ($index + 1) . ': ' . $storedFacePath);
                $similarity = 0.0;
                
                // PRIORITY 1: Try Face++ API first (BEST for face recognition)
                $facePlusPlusSimilarity = $this->compareFacesWithFacePlusPlus($storedFacePath, $tempFacePath);
                if ($facePlusPlusSimilarity > 0) {
                    $similarity = $facePlusPlusSimilarity;
                    Log::info('Face++ API comparison result: ' . $similarity);
                }
                
                // PRIORITY 2: Try Google Cloud Vision (if Face++ not available)
                if ($similarity < 0.5) {
                    Log::info('Checking for Google Cloud Vision credentials...');
                    $credentials = $this->getCredentials();
                    Log::info('Google Cloud Vision credentials: ' . ($credentials ? 'FOUND' : 'NOT FOUND'));
                    
                    if ($credentials) {
                        try {
                            $googleSimilarity = $this->compareFaces($storedFacePath, $tempFacePath);
                            if ($googleSimilarity > $similarity) {
                                $similarity = $googleSimilarity;
                            }
                            Log::info('Google Cloud Vision comparison result: ' . $googleSimilarity);
                        } catch (\Exception $e) {
                            Log::warning('Google Cloud Vision comparison failed: ' . $e->getMessage());
                        }
                    }
                }
                
                // SECURITY: NO FALLBACK METHODS - Generic image comparison is NOT secure
                // Only use face-specific APIs (Face++, Google Vision)
                // If no API is available, we MUST reject for security
                if ($similarity < 0.5) {
                    Log::error('SECURITY ALERT: No face recognition API available - Cannot verify face securely');
                    Log::error('Face++ and Google Vision both failed or unavailable - REJECTING for security');
                    $similarity = 0.0; // Explicitly set to 0 to ensure rejection
                }

                // Track the best match
                if ($similarity > $maxSimilarity) {
                    $maxSimilarity = $similarity;
                    $bestMatchPath = $storedFacePath;
                }
            }

            // Clean up temporary file
            $tempFilePath = storage_path('app/public/' . $tempFacePath);
            if (file_exists($tempFilePath)) {
                unlink($tempFilePath);
            }

            Log::info('=== COMPARISON LOOP COMPLETED ===');
            Log::warning('Face verification - Best match: ' . ($bestMatchPath ?? 'NONE') . ', Similarity: ' . $maxSimilarity . ', Threshold: ' . $threshold);
            
            // CRITICAL SECURITY CHECK: If no valid comparison was made, reject
            if ($maxSimilarity == 0.0) {
                Log::error('SECURITY ALERT: Face verification failed - No valid comparison could be made');
                Log::error('Max similarity is 0.0 - This means no comparison method succeeded');
                return false;
            }
            
            // DISABLED: Normalization is too risky and can cause false positives
            // Only allow if similarity is already very high (98% of threshold)
            // if ($maxSimilarity >= ($threshold * 0.98) && $maxSimilarity < $threshold) {
            //     Log::info('Trying normalization for better angle tolerance (similarity: ' . $maxSimilarity . ' is very close to threshold)');
            //     $normalizedResult = $this->verifyFaceWithNormalization($capturedFaceBase64, $storedFacePaths, $threshold);
            //     
            //     // Even with normalization, require minimum similarity
            //     if ($normalizedResult && $maxSimilarity >= 0.7) {
            //         return true;
            //     }
            // }
            
            // CRITICAL: Must meet or exceed threshold - NO EXCEPTIONS
            Log::info('Final check - Similarity: ' . $maxSimilarity . ' vs Threshold: ' . $threshold);
            if ($maxSimilarity >= $threshold) {
                Log::info('✓ Face verification PASSED - Similarity: ' . $maxSimilarity . ' >= Threshold: ' . $threshold);
                return true;
            } else {
                Log::warning('✗ Face verification FAILED - Similarity: ' . $maxSimilarity . ' < Threshold: ' . $threshold);
                return false;
            }
        } catch (\Exception $e) {
            Log::error('CRITICAL: Face verification error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            // SECURITY: On any error, reject the login
            return false;
        }
    }

    /**
     * Detect if a base64 image contains a face
     * CRITICAL SECURITY: Must verify face exists before comparison
     * 
     * @param string $base64Image Base64 encoded image
     * @return bool True if face detected, false otherwise
     */
    private function detectFaceInBase64(string $base64Image): bool
    {
        try {
            // Try Face++ first (best for face detection)
            $apiKey = config('services.faceplusplus.api_key');
            $apiSecret = config('services.faceplusplus.api_secret');
            $apiUrl = config('services.faceplusplus.api_url', 'https://api-us.faceplusplus.com/facepp/v3');
            
            if ($apiKey && $apiSecret) {
                // Decode base64
                $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64Image));
                if (!$imageData) {
                    return false;
                }
                
                // Save temporarily
                $tempPath = storage_path('app/temp_face_check_' . uniqid() . '.jpg');
                file_put_contents($tempPath, $imageData);
                
                try {
                    $faceToken = $this->detectFaceWithFacePlusPlus($tempPath, $apiKey, $apiSecret, $apiUrl);
                    unlink($tempPath);
                    
                    if ($faceToken) {
                        Log::info('Face++ detected face in uploaded image');
                        return true;
                    }
                } catch (\Exception $e) {
                    if (file_exists($tempPath)) {
                        unlink($tempPath);
                    }
                    Log::warning('Face++ face detection failed: ' . $e->getMessage());
                }
            }
            
            // Try Google Cloud Vision as fallback
            $credentials = $this->getCredentials();
            if ($credentials) {
                try {
                    $imageAnnotator = new ImageAnnotatorClient([
                        'credentials' => $credentials
                    ]);
                    
                    $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64Image));
                    if (!$imageData) {
                        return false;
                    }
                    
                    $image = new Image();
                    $image->setContent($imageData);
                    
                    $feature = new Feature();
                    $feature->setType(Type::FACE_DETECTION);
                    
                    $annotateRequest = new AnnotateImageRequest();
                    $annotateRequest->setImage($image);
                    $annotateRequest->setFeatures([$feature]);
                    
                    $batchRequest = new BatchAnnotateImagesRequest();
                    $batchRequest->setRequests([$annotateRequest]);
                    
                    $response = $imageAnnotator->batchAnnotateImages($batchRequest);
                    $responses = $response->getResponses();
                    
                    $imageAnnotator->close();
                    
                    if ($responses && count($responses) > 0) {
                        $firstResponse = $responses[0];
                        $faces = $firstResponse->getFaceAnnotations();
                        
                        if ($faces && count($faces) > 0) {
                            Log::info('Google Vision detected face in uploaded image');
                            return true;
                        }
                    }
                } catch (\Exception $e) {
                    Log::warning('Google Vision face detection failed: ' . $e->getMessage());
                }
            }
            
            // If no API is available, we cannot verify face exists - REJECT for security
            Log::error('SECURITY ALERT: No face detection API available - Cannot verify if image contains a face');
            return false;
            
        } catch (\Exception $e) {
            Log::error('Face detection error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Compare two images using perceptual hashing (simpler, more reliable)
     * NOTE: This method is NOT used for face verification anymore - kept for reference only
     * 
     * @param string $image1Path Path to first image
     * @param string $image2Path Path to second image
     * @return float Similarity score between 0 and 1
     */
    private function compareImagesByHash(string $image1Path, string $image2Path): float
    {
        try {
            if (!function_exists('imagecreatefromstring')) {
                return 0.0;
            }

            $image1Path = storage_path('app/public/' . $image1Path);
            $image2Path = storage_path('app/public/' . $image2Path);

            if (!file_exists($image1Path) || !file_exists($image2Path)) {
                return 0.0;
            }

            // Read images
            $image1Data = file_get_contents($image1Path);
            $image2Data = file_get_contents($image2Path);

            $img1 = imagecreatefromstring($image1Data);
            $img2 = imagecreatefromstring($image2Data);

            if (!$img1 || !$img2) {
                return 0.0;
            }

            // Resize images to small size for comparison (8x8)
            $size = 8;
            $thumb1 = imagecreatetruecolor($size, $size);
            $thumb2 = imagecreatetruecolor($size, $size);

            imagecopyresampled($thumb1, $img1, 0, 0, 0, 0, $size, $size, imagesx($img1), imagesy($img1));
            imagecopyresampled($thumb2, $img2, 0, 0, 0, 0, $size, $size, imagesx($img2), imagesy($img2));

            // Calculate average brightness
            $avg1 = 0;
            $avg2 = 0;
            for ($x = 0; $x < $size; $x++) {
                for ($y = 0; $y < $size; $y++) {
                    $rgb1 = imagecolorat($thumb1, $x, $y);
                    $rgb2 = imagecolorat($thumb2, $x, $y);
                    $avg1 += (($rgb1 >> 16) & 0xFF) + (($rgb1 >> 8) & 0xFF) + ($rgb1 & 0xFF);
                    $avg2 += (($rgb2 >> 16) & 0xFF) + (($rgb2 >> 8) & 0xFF) + ($rgb2 & 0xFF);
                }
            }
            $avg1 /= ($size * $size * 3);
            $avg2 /= ($size * $size * 3);

            // Calculate hash (1 if pixel is brighter than average, 0 otherwise)
            $hash1 = '';
            $hash2 = '';
            $matches = 0;
            $total = 0;

            for ($x = 0; $x < $size; $x++) {
                for ($y = 0; $y < $size; $y++) {
                    $rgb1 = imagecolorat($thumb1, $x, $y);
                    $rgb2 = imagecolorat($thumb2, $x, $y);
                    
                    $brightness1 = (($rgb1 >> 16) & 0xFF) + (($rgb1 >> 8) & 0xFF) + ($rgb1 & 0xFF);
                    $brightness2 = (($rgb2 >> 16) & 0xFF) + (($rgb2 >> 8) & 0xFF) + ($rgb2 & 0xFF);
                    
                    $bit1 = $brightness1 > $avg1 ? '1' : '0';
                    $bit2 = $brightness2 > $avg2 ? '1' : '0';
                    
                    if ($bit1 === $bit2) {
                        $matches++;
                    }
                    $total++;
                }
            }

            imagedestroy($img1);
            imagedestroy($img2);
            imagedestroy($thumb1);
            imagedestroy($thumb2);

            // Return similarity as percentage of matching bits
            return $matches / $total;
        } catch (\Exception $e) {
            Log::error('Image hash comparison error: ' . $e->getMessage());
            return 0.0;
        }
    }

    /**
     * Compare two images using histogram comparison (better for face images)
     * 
     * @param string $image1Path Path to first image
     * @param string $image2Path Path to second image
     * @return float Similarity score between 0 and 1
     */
    private function compareImagesByHistogram(string $image1Path, string $image2Path): float
    {
        try {
            if (!function_exists('imagecreatefromstring')) {
                return 0.0;
            }

            $image1Path = storage_path('app/public/' . $image1Path);
            $image2Path = storage_path('app/public/' . $image2Path);

            if (!file_exists($image1Path) || !file_exists($image2Path)) {
                return 0.0;
            }

            // Read and resize images to same size for comparison
            $image1Data = file_get_contents($image1Path);
            $image2Data = file_get_contents($image2Path);

            $img1 = imagecreatefromstring($image1Data);
            $img2 = imagecreatefromstring($image2Data);

            if (!$img1 || !$img2) {
                return 0.0;
            }

            // Resize both images to same size (100x100 for better comparison)
            $size = 100;
            $thumb1 = imagecreatetruecolor($size, $size);
            $thumb2 = imagecreatetruecolor($size, $size);

            imagecopyresampled($thumb1, $img1, 0, 0, 0, 0, $size, $size, imagesx($img1), imagesy($img1));
            imagecopyresampled($thumb2, $img2, 0, 0, 0, 0, $size, $size, imagesx($img2), imagesy($img2));

            // Convert to grayscale and build histograms
            $hist1 = array_fill(0, 256, 0);
            $hist2 = array_fill(0, 256, 0);

            for ($x = 0; $x < $size; $x++) {
                for ($y = 0; $y < $size; $y++) {
                    $rgb1 = imagecolorat($thumb1, $x, $y);
                    $rgb2 = imagecolorat($thumb2, $x, $y);
                    
                    // Convert to grayscale
                    $r1 = ($rgb1 >> 16) & 0xFF;
                    $g1 = ($rgb1 >> 8) & 0xFF;
                    $b1 = $rgb1 & 0xFF;
                    $gray1 = (int)(0.299 * $r1 + 0.587 * $g1 + 0.114 * $b1);
                    
                    $r2 = ($rgb2 >> 16) & 0xFF;
                    $g2 = ($rgb2 >> 8) & 0xFF;
                    $b2 = $rgb2 & 0xFF;
                    $gray2 = (int)(0.299 * $r2 + 0.587 * $g2 + 0.114 * $b2);
                    
                    $hist1[$gray1]++;
                    $hist2[$gray2]++;
                }
            }

            // Normalize histograms
            $total = $size * $size;
            for ($i = 0; $i < 256; $i++) {
                $hist1[$i] /= $total;
                $hist2[$i] /= $total;
            }

            // Calculate correlation coefficient (similarity)
            $sum1 = 0;
            $sum2 = 0;
            $sumSq1 = 0;
            $sumSq2 = 0;
            $sumProd = 0;

            for ($i = 0; $i < 256; $i++) {
                $sum1 += $hist1[$i];
                $sum2 += $hist2[$i];
                $sumSq1 += $hist1[$i] * $hist1[$i];
                $sumSq2 += $hist2[$i] * $hist2[$i];
                $sumProd += $hist1[$i] * $hist2[$i];
            }

            $mean1 = $sum1 / 256;
            $mean2 = $sum2 / 256;

            $num = $sumProd - 256 * $mean1 * $mean2;
            $den = sqrt(($sumSq1 - 256 * $mean1 * $mean1) * ($sumSq2 - 256 * $mean2 * $mean2));

            if ($den == 0) {
                imagedestroy($img1);
                imagedestroy($img2);
                imagedestroy($thumb1);
                imagedestroy($thumb2);
                return 0.0;
            }

            $correlation = $num / $den;

            imagedestroy($img1);
            imagedestroy($img2);
            imagedestroy($thumb1);
            imagedestroy($thumb2);

            // Normalize correlation to 0-1 range (correlation is -1 to 1)
            return max(0.0, ($correlation + 1) / 2);
        } catch (\Exception $e) {
            Log::error('Image histogram comparison error: ' . $e->getMessage());
            return 0.0;
        }
    }

    /**
     * Normalize image for better comparison (rotate, flip, etc.)
     * This helps compare faces from different angles
     * 
     * @param string $imagePath Path to image
     * @param array $transformations Array of transformations to apply
     * @return string|null Path to normalized image
     */
    private function normalizeImage(string $imagePath, array $transformations = []): ?string
    {
        try {
            if (!function_exists('imagecreatefromstring')) {
                return null;
            }

            $fullPath = storage_path('app/public/' . $imagePath);
            if (!file_exists($fullPath)) {
                return null;
            }

            $imageData = file_get_contents($fullPath);
            $img = imagecreatefromstring($imageData);
            
            if (!$img) {
                return null;
            }

            // Apply transformations
            foreach ($transformations as $transform) {
                switch ($transform) {
                    case 'flip_horizontal':
                        imageflip($img, IMG_FLIP_HORIZONTAL);
                        break;
                    case 'flip_vertical':
                        imageflip($img, IMG_FLIP_VERTICAL);
                        break;
                    case 'rotate_5':
                        $img = imagerotate($img, 5, 0);
                        break;
                    case 'rotate_-5':
                        $img = imagerotate($img, -5, 0);
                        break;
                }
            }

            // Save normalized image
            $normalizedPath = 'face_images/normalized_' . uniqid() . '.jpg';
            $normalizedFullPath = storage_path('app/public/' . $normalizedPath);
            
            // Ensure directory exists
            $dir = dirname($normalizedFullPath);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            imagejpeg($img, $normalizedFullPath, 85);
            imagedestroy($img);

            return $normalizedPath;
        } catch (\Exception $e) {
            Log::error('Image normalization error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Compare face with multiple normalized versions for better angle tolerance
     * SECURITY: Only used when similarity is already very close to threshold
     * 
     * @param string $capturedFaceBase64 Base64 encoded captured face
     * @param array $storedFacePaths Array of stored face image paths
     * @param float $threshold Similarity threshold (STRICT)
     * @return bool
     */
    public function verifyFaceWithNormalization(string $capturedFaceBase64, array $storedFacePaths, float $threshold = 0.75): bool
    {
        // SECURITY: Only use minimal normalizations to prevent false positives
        // Only slight rotations, no flips (flips can match different people)
        $normalizations = [
            [], // Original (already checked)
            ['rotate_3'], // Very slight right tilt (3 degrees only)
            ['rotate_-3'], // Very slight left tilt (3 degrees only)
        ];

        $maxSimilarity = 0.0;

        foreach ($normalizations as $normalization) {
            // For each normalization, compare against all stored faces
            $tempFacePath = $this->saveFaceImageDirectly($capturedFaceBase64);
            
            if ($tempFacePath && !empty($normalization)) {
                // Apply normalization to captured face
                $normalizedPath = $this->normalizeImage($tempFacePath, $normalization);
                if ($normalizedPath) {
                    // Clean up original temp
                    $originalPath = storage_path('app/public/' . $tempFacePath);
                    if (file_exists($originalPath)) {
                        unlink($originalPath);
                    }
                    $tempFacePath = $normalizedPath;
                }
            }

            if (!$tempFacePath) {
                continue;
            }

            // Compare normalized captured face against all stored faces
            foreach ($storedFacePaths as $storedFacePath) {
                if (empty($storedFacePath)) {
                    continue;
                }

                $similarity = 0.0;
                
                // Try histogram comparison (better for angle variations)
                $histSimilarity = $this->compareImagesByHistogram($storedFacePath, $tempFacePath);
                
                // Also try hash comparison
                $hashSimilarity = $this->compareImagesByHash($storedFacePath, $tempFacePath);
                
                // SECURITY: Require both methods to agree (use average)
                // This prevents false positives from different people
                if ($histSimilarity >= 0.65 && $hashSimilarity >= 0.65) {
                    $similarity = ($histSimilarity + $hashSimilarity) / 2;
                } else {
                    // If methods disagree, use the lower score for security
                    $similarity = min($histSimilarity, $hashSimilarity);
                }
                
                if ($similarity > $maxSimilarity) {
                    $maxSimilarity = $similarity;
                }
            }

            // Clean up temp file
            $tempFilePath = storage_path('app/public/' . $tempFacePath);
            if (file_exists($tempFilePath)) {
                unlink($tempFilePath);
            }
        }

        Log::info('Face verification with normalization - Max similarity: ' . $maxSimilarity . ', Threshold: ' . $threshold);
        
        // SECURITY: Even with normalization, require strict threshold
        if ($maxSimilarity >= $threshold) {
            Log::info('Normalized face verification PASSED - Similarity: ' . $maxSimilarity);
            return true;
        } else {
            Log::warning('Normalized face verification FAILED - Similarity: ' . $maxSimilarity . ' < Threshold: ' . $threshold);
            return false;
        }
    }

    /**
     * Compare faces using Face++ API (BEST for face recognition)
     * Face++ is specialized in face recognition and provides very accurate results
     * 
     * @param string $storedFacePath Path to stored face image
     * @param string $capturedFacePath Path to captured face image
     * @return float Similarity score between 0 and 1, or 0 if API unavailable
     */
    private function compareFacesWithFacePlusPlus(string $storedFacePath, string $capturedFacePath): float
    {
        try {
            $apiKey = config('services.faceplusplus.api_key');
            $apiSecret = config('services.faceplusplus.api_secret');
            $apiUrl = config('services.faceplusplus.api_url', 'https://api-us.faceplusplus.com/facepp/v3');

            if (!$apiKey || !$apiSecret) {
                Log::info('Face++ API credentials not configured - skipping Face++ comparison');
                return 0.0;
            }

            Log::info('Face++ API credentials found - using Face++ for comparison');

            $storedFullPath = storage_path('app/public/' . $storedFacePath);
            $capturedFullPath = storage_path('app/public/' . $capturedFacePath);

            if (!file_exists($storedFullPath) || !file_exists($capturedFullPath)) {
                Log::warning('Face++: Image files not found - Stored: ' . ($storedFullPath . ' (' . (file_exists($storedFullPath) ? 'EXISTS' : 'NOT FOUND') . ')') . ', Captured: ' . ($capturedFullPath . ' (' . (file_exists($capturedFullPath) ? 'EXISTS' : 'NOT FOUND') . ')'));
                return 0.0;
            }

            // Step 1: Detect faces in both images and get face tokens
            Log::info('Face++: Detecting face in stored image...');
            $storedFaceToken = $this->detectFaceWithFacePlusPlus($storedFullPath, $apiKey, $apiSecret, $apiUrl);
            
            Log::info('Face++: Detecting face in captured image...');
            $capturedFaceToken = $this->detectFaceWithFacePlusPlus($capturedFullPath, $apiKey, $apiSecret, $apiUrl);

            if (!$storedFaceToken || !$capturedFaceToken) {
                Log::warning('Face++: Could not detect faces - Stored: ' . ($storedFaceToken ? 'OK' : 'FAILED') . ', Captured: ' . ($capturedFaceToken ? 'OK' : 'FAILED'));
                return 0.0;
            }

            // Step 2: Compare the two face tokens
            Log::info('Face++: Comparing face tokens...');
            $similarity = $this->compareFaceTokensWithFacePlusPlus($storedFaceToken, $capturedFaceToken, $apiKey, $apiSecret, $apiUrl);

            Log::info('Face++ final comparison result: ' . $similarity);
            return $similarity;

        } catch (\Exception $e) {
            Log::error('Face++ API error: ' . $e->getMessage());
            Log::error('Face++ stack trace: ' . $e->getTraceAsString());
            return 0.0;
        }
    }

    /**
     * Detect face in image using Face++ API and return face token
     * 
     * @param string $imagePath Full path to image file
     * @param string $apiKey Face++ API key
     * @param string $apiSecret Face++ API secret
     * @param string $apiUrl Face++ API URL
     * @return string|null Face token or null if detection fails
     */
    private function detectFaceWithFacePlusPlus(string $imagePath, string $apiKey, string $apiSecret, string $apiUrl): ?string
    {
        try {
            $url = $apiUrl . '/detect';
            
            // Read image file
            $imageData = file_get_contents($imagePath);
            if (!$imageData) {
                Log::warning('Face++: Could not read image file: ' . $imagePath);
                return null;
            }

            // Determine MIME type
            $mimeType = mime_content_type($imagePath);
            if (!$mimeType) {
                $mimeType = 'image/jpeg'; // Default
            }

            // Prepare multipart form data
            $boundary = uniqid();
            $delimiter = '-------------' . $boundary;
            
            $postData = '';
            $postData .= '--' . $delimiter . "\r\n";
            $postData .= 'Content-Disposition: form-data; name="api_key"' . "\r\n\r\n";
            $postData .= $apiKey . "\r\n";
            
            $postData .= '--' . $delimiter . "\r\n";
            $postData .= 'Content-Disposition: form-data; name="api_secret"' . "\r\n\r\n";
            $postData .= $apiSecret . "\r\n";
            
            $postData .= '--' . $delimiter . "\r\n";
            $postData .= 'Content-Disposition: form-data; name="return_landmark"' . "\r\n\r\n";
            $postData .= '0' . "\r\n";
            
            $postData .= '--' . $delimiter . "\r\n";
            $postData .= 'Content-Disposition: form-data; name="return_attributes"' . "\r\n\r\n";
            $postData .= 'none' . "\r\n";
            
            $postData .= '--' . $delimiter . "\r\n";
            $postData .= 'Content-Disposition: form-data; name="image_file"; filename="' . basename($imagePath) . '"' . "\r\n";
            $postData .= 'Content-Type: ' . $mimeType . "\r\n\r\n";
            $postData .= $imageData . "\r\n";
            $postData .= '--' . $delimiter . '--';

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: multipart/form-data; boundary=' . $delimiter,
                'Content-Length: ' . strlen($postData)
            ]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            curl_close($ch);

            if ($curlError) {
                Log::warning('Face++ detect cURL error: ' . $curlError);
                return null;
            }

            if ($httpCode !== 200) {
                Log::warning('Face++ detect API returned HTTP ' . $httpCode . ': ' . substr($response, 0, 500));
                return null;
            }

            $result = json_decode($response, true);

            if (!$result) {
                Log::warning('Face++ detect: Invalid JSON response: ' . substr($response, 0, 500));
                return null;
            }

            if (isset($result['error_message'])) {
                Log::warning('Face++ detect error: ' . $result['error_message']);
                return null;
            }

            if (isset($result['faces']) && count($result['faces']) > 0) {
                $faceToken = $result['faces'][0]['face_token'] ?? null;
                if ($faceToken) {
                    Log::info('Face++ detected face token successfully');
                    return $faceToken;
                }
            }

            Log::warning('Face++: No faces detected in image');
            return null;

        } catch (\Exception $e) {
            Log::error('Face++ detect exception: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return null;
        }
    }

    /**
     * Compare two face tokens using Face++ API
     * 
     * @param string $faceToken1 First face token
     * @param string $faceToken2 Second face token
     * @param string $apiKey Face++ API key
     * @param string $apiSecret Face++ API secret
     * @param string $apiUrl Face++ API URL
     * @return float Similarity score between 0 and 1
     */
    private function compareFaceTokensWithFacePlusPlus(string $faceToken1, string $faceToken2, string $apiKey, string $apiSecret, string $apiUrl): float
    {
        try {
            $url = $apiUrl . '/compare';
            
            $postData = [
                'api_key' => $apiKey,
                'api_secret' => $apiSecret,
                'face_token1' => $faceToken1,
                'face_token2' => $faceToken2,
            ];

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode !== 200) {
                Log::warning('Face++ compare API returned HTTP ' . $httpCode . ': ' . $response);
                return 0.0;
            }

            $result = json_decode($response, true);

            if (isset($result['error_message'])) {
                Log::warning('Face++ compare error: ' . $result['error_message']);
                return 0.0;
            }

            // Face++ returns confidence score (0-100), convert to 0-1
            if (isset($result['confidence'])) {
                $confidence = (float) $result['confidence'];
                $similarity = $confidence / 100.0; // Convert 0-100 to 0-1
                Log::info('Face++ confidence: ' . $confidence . ' -> Similarity: ' . $similarity);
                return $similarity;
            }

            Log::warning('Face++: No confidence score in response');
            return 0.0;

        } catch (\Exception $e) {
            Log::error('Face++ compare exception: ' . $e->getMessage());
            return 0.0;
        }
    }
}

