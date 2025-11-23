<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Google\Cloud\Vision\V1\Client\ImageAnnotatorClient;
use Google\Cloud\Vision\V1\Image;
use Google\Cloud\Vision\V1\AnnotateImageRequest;
use Google\Cloud\Vision\V1\Feature;
use Google\Cloud\Vision\V1\Feature\Type;
use Google\Cloud\Vision\V1\BatchAnnotateImagesRequest;

class OcrController extends AdminController
{
    /**
     * Process image with Google Cloud Vision API OCR
     */
    public function processImage(Request $request)
    {
        // Ensure we always return JSON
        $request->headers->set('Accept', 'application/json');
        
        try {
            $request->validate([
                'image' => 'required|image|max:10240', // 10MB max
                'side' => 'required|in:front,back'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed: ' . $e->getMessage(),
                'errors' => $e->errors()
            ], 422);
        }

        try {
            // Check if Google Cloud credentials are configured
            $credentialsPath = config('services.google.credentials_path');
            $credentialsJson = config('services.google.credentials_json');
            $envPath = env('GOOGLE_APPLICATION_CREDENTIALS');
            $envJson = env('GOOGLE_CREDENTIALS_JSON');
            
            // Build detailed error message
            $errorDetails = [];
            $errorDetails[] = "❌ Google Cloud Vision API is not configured.";
            $errorDetails[] = "";
            $errorDetails[] = "📋 Configuration Status:";
            $errorDetails[] = "   • .env file: " . (file_exists(base_path('.env')) ? "✅ Found" : "❌ Not found");
            $errorDetails[] = "   • GOOGLE_APPLICATION_CREDENTIALS in .env: " . ($envPath ? "✅ Found" : "❌ NOT SET");
            $errorDetails[] = "   • GOOGLE_CREDENTIALS_JSON in .env: " . ($envJson ? "✅ Found" : "❌ NOT SET");
            $errorDetails[] = "   • Config loaded: " . (($credentialsPath || $credentialsJson) ? "✅ Yes" : "❌ No");
            
            if ($credentialsPath) {
                $errorDetails[] = "   • Credentials file path: " . $credentialsPath;
                $errorDetails[] = "   • File exists: " . (file_exists($credentialsPath) ? "✅ Yes" : "❌ No - File not found!");
            }
            
            $errorDetails[] = "";
            $errorDetails[] = "🔧 How to Fix:";
            $errorDetails[] = "";
            $errorDetails[] = "1. Open your .env file:";
            $errorDetails[] = "   " . base_path('.env');
            $errorDetails[] = "";
            $errorDetails[] = "2. Add this line at the end:";
            $examplePath = base_path('storage/app/google-credentials.json');
            $errorDetails[] = "   GOOGLE_APPLICATION_CREDENTIALS=" . $examplePath;
            $errorDetails[] = "";
            $errorDetails[] = "3. Get Google Cloud credentials:";
            $errorDetails[] = "   • Go to: https://console.cloud.google.com/";
            $errorDetails[] = "   • Enable Cloud Vision API";
            $errorDetails[] = "   • Create service account";
            $errorDetails[] = "   • Download JSON key";
            $errorDetails[] = "   • Save as: " . $examplePath;
            $errorDetails[] = "";
            $errorDetails[] = "4. Run: php artisan config:clear";
            $errorDetails[] = "";
            $errorDetails[] = "5. Verify: php artisan google:check";
            $errorDetails[] = "";
            $errorDetails[] = "📚 Help:";
            $errorDetails[] = "   • Setup guide: /admin/id-reader/setup";
            $errorDetails[] = "   • Check config: " . url('/admin/id-reader/check-config');
            $errorDetails[] = "   • Diagnose: " . url('/admin/id-reader/diagnose');
            
            if (!$credentialsPath && !$credentialsJson) {
                return response()->json([
                    'success' => false,
                    'error' => implode("\n", $errorDetails),
                    'details' => [
                        'env_file_exists' => file_exists(base_path('.env')),
                        'env_credentials_path' => $envPath ?: 'NOT SET',
                        'env_credentials_json' => $envJson ? 'SET' : 'NOT SET',
                        'config_credentials_path' => $credentialsPath ?: 'NOT SET',
                        'config_credentials_json' => $credentialsJson ? 'SET' : 'NOT SET',
                        'credentials_file_exists' => $credentialsPath && file_exists($credentialsPath),
                        'example_path' => $examplePath,
                    ]
                ], 400);
            }

            // Get the image file
            $imageFile = $request->file('image');
            $imageContent = file_get_contents($imageFile->getRealPath());

            // Get credentials
            $credentials = $this->getCredentials();
            if (!$credentials) {
                return response()->json([
                    'success' => false,
                    'error' => 'Google Cloud credentials not found. Please configure GOOGLE_APPLICATION_CREDENTIALS or GOOGLE_CREDENTIALS_JSON.'
                ], 400);
            }

            // Initialize Google Cloud Vision client
            $imageAnnotator = new ImageAnnotatorClient([
                'credentials' => $credentials
            ]);

            // Create image object
            $image = new Image();
            $image->setContent($imageContent);

            // Create feature for text detection
            $feature = new Feature();
            $feature->setType(Type::TEXT_DETECTION);

            // Create annotate image request
            $annotateRequest = new AnnotateImageRequest();
            $annotateRequest->setImage($image);
            $annotateRequest->setFeatures([$feature]);

            // Create batch request
            $batchRequest = new BatchAnnotateImagesRequest();
            $batchRequest->setRequests([$annotateRequest]);

            // Perform text detection
            $response = $imageAnnotator->batchAnnotateImages($batchRequest);
            $responses = $response->getResponses();

            $extractedText = '';
            if ($responses && count($responses) > 0) {
                $firstResponse = $responses[0];
                $textAnnotations = $firstResponse->getTextAnnotations();
                if ($textAnnotations && count($textAnnotations) > 0) {
                    // The first annotation contains the entire detected text
                    $extractedText = $textAnnotations[0]->getDescription();
                }
            }

            // Extract face image if processing front side
            $faceImageBase64 = null;
            if ($request->input('side') === 'front') {
                \Log::info('Attempting to extract face image from front side');
                $faceImageBase64 = $this->extractFaceImageAsBase64($imageContent);
                if ($faceImageBase64) {
                    \Log::info('Face image extracted successfully');
                } else {
                    \Log::warning('Face image extraction returned null - no face detected or extraction failed');
                }
            }

            $imageAnnotator->close();

            return response()->json([
                'success' => true,
                'text' => $extractedText,
                'side' => $request->input('side'),
                'face_image' => $faceImageBase64 // Base64 encoded face image
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed: ' . $e->getMessage(),
                'errors' => $e->errors()
            ], 422);
        } catch (\Google\ApiCore\ApiException $e) {
            \Log::error('Google Cloud Vision API Error: ' . $e->getMessage());
            
            $errorMessage = 'Google Cloud Vision API Error: ' . $e->getMessage();
            $errorDetails = [
                'status' => $e->getStatus(),
                'code' => $e->getCode(),
            ];
            
            // Check for billing error
            if ($e->getStatus() === 'PERMISSION_DENIED' || $e->getCode() === 7) {
                $errorMessageStr = $e->getMessage();
                $errorDetailsJson = json_decode($errorMessageStr, true);
                
                // Try to parse as JSON, if not, check the message string
                if (is_array($errorDetailsJson) && isset($errorDetailsJson['reason']) && $errorDetailsJson['reason'] === 'BILLING_DISABLED') {
                    $projectId = $errorDetailsJson['errorInfoMetadata']['consumer'] ?? 'your-project';
                    $projectId = str_replace('projects/', '', $projectId);
                    $billingUrl = isset($errorDetailsJson['details'][0]['links'][0]['url']) 
                        ? $errorDetailsJson['details'][0]['links'][0]['url'] 
                        : "https://console.cloud.google.com/billing/enable?project=" . $projectId;
                    
                    $errorMessage = "⚠️ Billing Not Enabled\n\n";
                    $errorMessage .= "Google Cloud Vision API requires billing to be enabled on your project, even for the free tier.\n\n";
                    $errorMessage .= "📋 How to Enable Billing:\n\n";
                    $errorMessage .= "1. Click the button below or go to: " . $billingUrl . "\n";
                    $errorMessage .= "2. Select your payment method\n";
                    $errorMessage .= "3. Enable billing for project: " . $projectId . "\n\n";
                    $errorMessage .= "💰 Free Tier:\n";
                    $errorMessage .= "   • First 1,000 requests per month are FREE\n";
                    $errorMessage .= "   • After that: \$1.50 per 1,000 requests\n\n";
                    $errorMessage .= "⏱️ After enabling billing, wait 2-3 minutes for it to activate, then try again.\n";
                    
                    $errorDetails['billing_required'] = true;
                    $errorDetails['billing_url'] = $billingUrl;
                    $errorDetails['project_id'] = $projectId;
                } elseif (strpos($errorMessageStr, 'BILLING_DISABLED') !== false || strpos($errorMessageStr, 'billing') !== false) {
                    // Fallback: check if message contains billing keywords
                    preg_match('/projects\/(\d+)/', $errorMessageStr, $matches);
                    $projectId = $matches[1] ?? '453618879053';
                    $billingUrl = "https://console.cloud.google.com/billing/enable?project=" . $projectId;
                    
                    $errorMessage = "⚠️ Billing Not Enabled\n\n";
                    $errorMessage .= "Google Cloud Vision API requires billing to be enabled on your project, even for the free tier.\n\n";
                    $errorMessage .= "📋 How to Enable Billing:\n\n";
                    $errorMessage .= "1. Click the button below or go to: " . $billingUrl . "\n";
                    $errorMessage .= "2. Select your payment method\n";
                    $errorMessage .= "3. Enable billing for project: " . $projectId . "\n\n";
                    $errorMessage .= "💰 Free Tier:\n";
                    $errorMessage .= "   • First 1,000 requests per month are FREE\n";
                    $errorMessage .= "   • After that: \$1.50 per 1,000 requests\n\n";
                    $errorMessage .= "⏱️ After enabling billing, wait 2-3 minutes for it to activate, then try again.\n";
                    
                    $errorDetails['billing_required'] = true;
                    $errorDetails['billing_url'] = $billingUrl;
                    $errorDetails['project_id'] = $projectId;
                }
            }
            
            return response()->json([
                'success' => false,
                'error' => $errorMessage,
                'error_type' => 'Google API Error',
                'details' => $errorDetails
            ], 500);
        } catch (\Exception $e) {
            \Log::error('OCR Error: ' . $e->getMessage());
            \Log::error('OCR Error Trace: ' . $e->getTraceAsString());
            
            $errorMessage = 'OCR processing failed: ' . $e->getMessage();
            
            // Check for network/connectivity errors
            if (strpos($e->getMessage(), 'cURL error') !== false || 
                strpos($e->getMessage(), 'Could not resolve host') !== false ||
                strpos($e->getMessage(), 'Connection timed out') !== false ||
                strpos($e->getMessage(), 'Failed to connect') !== false) {
                $errorMessage = "🌐 Network Connection Error\n\n";
                $errorMessage .= "Cannot connect to Google Cloud Vision API servers.\n\n";
                $errorMessage .= "Possible causes:\n";
                $errorMessage .= "1. ❌ No internet connection\n";
                $errorMessage .= "2. 🔒 Firewall or proxy blocking the connection\n";
                $errorMessage .= "3. 🌍 DNS resolution issues\n";
                $errorMessage .= "4. 🚫 Corporate network restrictions\n\n";
                $errorMessage .= "How to fix:\n";
                $errorMessage .= "• Check your internet connection\n";
                $errorMessage .= "• Try accessing https://vision.googleapis.com in your browser\n";
                $errorMessage .= "• If behind a firewall/proxy, configure it to allow access to *.googleapis.com\n";
                $errorMessage .= "• Check your DNS settings or try using a different DNS (e.g., 8.8.8.8)\n";
                $errorMessage .= "• If on a corporate network, contact your IT administrator\n\n";
                $errorMessage .= "Error details: " . $e->getMessage();
            } elseif (strpos($e->getMessage(), 'credentials') !== false || strpos($e->getMessage(), 'authentication') !== false) {
                $errorMessage = 'Authentication failed. Please check your Google Cloud credentials file is valid and the service account has Vision API access.';
            } elseif (strpos($e->getMessage(), 'Permission') !== false || strpos($e->getMessage(), 'permission') !== false) {
                $errorMessage = 'Permission denied. Please ensure the service account has "Cloud Vision API User" or "Editor" role.';
            } elseif (strpos($e->getMessage(), 'not found') !== false || strpos($e->getMessage(), 'file') !== false) {
                $errorMessage = 'Credentials file not found. Please verify the path in your .env file is correct.';
            }
            
            return response()->json([
                'success' => false,
                'error' => $errorMessage,
                'error_type' => get_class($e),
                'original_error' => $e->getMessage(),
                'file' => basename($e->getFile()),
                'line' => $e->getLine(),
                'is_network_error' => (strpos($e->getMessage(), 'cURL error') !== false || strpos($e->getMessage(), 'Could not resolve host') !== false)
            ], 500);
        }
    }

    /**
     * Get Google Cloud credentials
     */
    private function getCredentials()
    {
        // Option 1: Credentials file path from config
        if ($credentialsPath = config('services.google.credentials_path')) {
            // Normalize path (handle Windows backslashes)
            $credentialsPath = str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $credentialsPath);
            // Remove quotes if present
            $credentialsPath = trim($credentialsPath, '"\'');
            
            if (file_exists($credentialsPath)) {
                $content = file_get_contents($credentialsPath);
                if ($content) {
                    $decoded = json_decode($content, true);
                    if ($decoded) {
                        return $decoded;
                    }
                }
            }
        }

        // Option 2: Credentials JSON string
        if ($credentialsJson = config('services.google.credentials_json')) {
            $decoded = json_decode($credentialsJson, true);
            if ($decoded) {
                return $decoded;
            }
        }

        // Option 3: Environment variable path (direct from .env)
        if ($envPath = env('GOOGLE_APPLICATION_CREDENTIALS')) {
            // Normalize path (handle Windows backslashes)
            $envPath = str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $envPath);
            // Remove quotes if present
            $envPath = trim($envPath, '"\'');
            
            if (file_exists($envPath)) {
                $content = file_get_contents($envPath);
                if ($content) {
                    $decoded = json_decode($content, true);
                    if ($decoded) {
                        return $decoded;
                    }
                }
            }
        }

        return null;
    }

    /**
     * Extract face image from ID card and return as base64
     */
    private function extractFaceImageAsBase64($imageData)
    {
        try {
            \Log::info('Starting face image extraction');
            
            // Get credentials
            $credentials = $this->getCredentials();
            if (!$credentials) {
                \Log::warning('Google Cloud credentials not found for face extraction');
                return null;
            }

            \Log::info('Credentials found, initializing Vision API client');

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

            \Log::info('Sending face detection request to Google Cloud Vision API');

            // Perform face detection
            $response = $imageAnnotator->batchAnnotateImages($batchRequest);
            $responses = $response->getResponses();

            if ($responses && count($responses) > 0) {
                $firstResponse = $responses[0];
                $faces = $firstResponse->getFaceAnnotations();

                \Log::info('Face detection response received. Faces found: ' . ($faces ? count($faces) : 0));

                if ($faces && count($faces) > 0) {
                    // Get the first (largest) face
                    $face = $faces[0];
                    $boundingPoly = $face->getBoundingPoly();
                    $vertices = $boundingPoly->getVertices();

                    \Log::info('Processing face with ' . count($vertices) . ' vertices');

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

                        \Log::info("Face bounding box: x1=$x1, y1=$y1, x2=$x2, y2=$y2");

                        // Check if GD extension is available
                        if (!function_exists('imagecreatefromstring')) {
                            \Log::error('GD extension not available. Cannot extract face image.');
                            $imageAnnotator->close();
                            return null;
                        }

                        \Log::info('GD extension available, loading image');

                        // Load original image
                        $originalImage = \imagecreatefromstring($imageData);
                        if (!$originalImage) {
                            \Log::error('Failed to create image from string');
                            $imageAnnotator->close();
                            return null;
                        }

                        // Get image dimensions
                        $width = \imagesx($originalImage);
                        $height = \imagesy($originalImage);

                        \Log::info("Original image dimensions: {$width}x{$height}");

                        // Calculate crop coordinates (add padding)
                        $padding = 20;
                        $cropX = max(0, $x1 - $padding);
                        $cropY = max(0, $y1 - $padding);
                        $cropWidth = min($width - $cropX, $x2 - $x1 + ($padding * 2));
                        $cropHeight = min($height - $cropY, $y2 - $y1 + ($padding * 2));

                        \Log::info("Crop coordinates: x=$cropX, y=$cropY, width=$cropWidth, height=$cropHeight");

                        // Create cropped image
                        $croppedImage = \imagecrop($originalImage, [
                            'x' => $cropX,
                            'y' => $cropY,
                            'width' => $cropWidth,
                            'height' => $cropHeight
                        ]);

                        if ($croppedImage) {
                            \Log::info('Face image cropped successfully');
                            
                            // Capture cropped image as base64
                            ob_start();
                            \imagejpeg($croppedImage, null, 90);
                            $croppedImageData = ob_get_clean();
                            
                            if ($croppedImageData) {
                                $base64 = base64_encode($croppedImageData);
                                
                                \imagedestroy($croppedImage);
                                \imagedestroy($originalImage);
                                $imageAnnotator->close();

                                \Log::info('Face image extracted and encoded successfully. Base64 length: ' . strlen($base64));
                                return 'data:image/jpeg;base64,' . $base64;
                            } else {
                                \Log::error('Failed to capture cropped image data');
                                \imagedestroy($croppedImage);
                            }
                        } else {
                            \Log::error('Failed to crop face image - imagecrop returned false');
                        }

                        \imagedestroy($originalImage);
                    } else {
                        \Log::warning('Face vertices count is less than 4: ' . count($vertices));
                    }
                } else {
                    \Log::warning('No faces detected in the image');
                }
            } else {
                \Log::warning('No response from face detection API');
            }

            $imageAnnotator->close();
        } catch (\Exception $e) {
            \Log::error('Face extraction error: ' . $e->getMessage());
            \Log::error('Face extraction error trace: ' . $e->getTraceAsString());
        }

        \Log::warning('Face extraction completed but returned null');
        return null;
    }
}

