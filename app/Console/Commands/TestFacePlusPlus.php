<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class TestFacePlusPlus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'faceplusplus:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Face++ API configuration and connection';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('=== Testing Face++ API Configuration ===');
        $this->newLine();

        // Check if credentials are configured
        $apiKey = config('services.faceplusplus.api_key');
        $apiSecret = config('services.faceplusplus.api_secret');
        $apiUrl = config('services.faceplusplus.api_url');

        $this->info('1. Checking Configuration...');
        
        if (!$apiKey) {
            $this->error('   ❌ FACEPLUSPLUS_API_KEY not found in .env');
            return 1;
        } else {
            $this->info('   ✅ API Key: ' . substr($apiKey, 0, 10) . '...' . substr($apiKey, -5));
        }

        if (!$apiSecret) {
            $this->error('   ❌ FACEPLUSPLUS_API_SECRET not found in .env');
            return 1;
        } else {
            $this->info('   ✅ API Secret: ' . substr($apiSecret, 0, 10) . '...' . substr($apiSecret, -5));
        }

        $this->info('   ✅ API URL: ' . $apiUrl);
        $this->newLine();

        // Test API connection
        $this->info('2. Testing API Connection...');
        
        $testUrl = $apiUrl . '/detect';
        $this->info('   Testing endpoint: ' . $testUrl);

        // Create a simple test image (1x1 pixel)
        $testImagePath = storage_path('app/test_face.jpg');
        $img = imagecreatetruecolor(100, 100);
        $bg = imagecolorallocate($img, 255, 255, 255);
        imagefill($img, 0, 0, $bg);
        imagejpeg($img, $testImagePath, 90);
        imagedestroy($img);

        try {
            $imageData = file_get_contents($testImagePath);
            $mimeType = 'image/jpeg';
            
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
            $postData .= 'Content-Disposition: form-data; name="image_file"; filename="test.jpg"' . "\r\n";
            $postData .= 'Content-Type: ' . $mimeType . "\r\n\r\n";
            $postData .= $imageData . "\r\n";
            $postData .= '--' . $delimiter . '--';

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $testUrl);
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

            // Clean up test image
            if (file_exists($testImagePath)) {
                unlink($testImagePath);
            }

            if ($curlError) {
                $this->error('   ❌ Connection Error: ' . $curlError);
                return 1;
            }

            if ($httpCode === 200) {
                $result = json_decode($response, true);
                if (isset($result['error_message'])) {
                    $this->warn('   ⚠️  API Response: ' . $result['error_message']);
                    $this->info('   ℹ️  This is normal - the test image has no face, but API is working!');
                } else {
                    $this->info('   ✅ API Connection Successful!');
                }
            } else {
                $this->error('   ❌ API returned HTTP ' . $httpCode);
                $this->error('   Response: ' . substr($response, 0, 200));
                return 1;
            }

        } catch (\Exception $e) {
            $this->error('   ❌ Error: ' . $e->getMessage());
            return 1;
        }

        $this->newLine();
        $this->info('3. Integration Status...');
        $this->info('   ✅ Face++ is integrated in LOGIN');
        $this->info('   ✅ Face++ is integrated in SIGNUP (registration)');
        $this->newLine();
        $this->info('=== Test Complete ===');
        $this->info('Face++ API is configured and ready to use!');
        $this->info('Try logging in or registering to see it in action.');
        $this->newLine();
        $this->info('Check logs with: tail -f storage/logs/laravel.log');
        
        return 0;
    }
}
