<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

class OcrConfigController extends AdminController
{
    /**
     * Check Google Cloud Vision API configuration status
     */
    public function check()
    {
        $credentialsPath = config('services.google.credentials_path');
        $credentialsJson = config('services.google.credentials_json');
        $envPath = env('GOOGLE_APPLICATION_CREDENTIALS');
        $envJson = env('GOOGLE_CREDENTIALS_JSON');
        
        $status = [
            'config_credentials_path' => $credentialsPath ?: 'NOT SET',
            'config_credentials_json' => $credentialsJson ? 'SET (length: ' . strlen($credentialsJson) . ')' : 'NOT SET',
            'env_credentials_path' => $envPath ?: 'NOT SET',
            'env_credentials_json' => $envJson ? 'SET (length: ' . strlen($envJson) . ')' : 'NOT SET',
        ];
        
        // Check if file exists
        if ($credentialsPath) {
            $status['file_exists'] = file_exists($credentialsPath) ? 'YES' : 'NO';
            if (file_exists($credentialsPath)) {
                $status['file_readable'] = is_readable($credentialsPath) ? 'YES' : 'NO';
            }
        }
        
        if ($envPath) {
            $status['env_file_exists'] = file_exists($envPath) ? 'YES' : 'NO';
        }
        
        // Check if JSON is valid
        if ($credentialsJson) {
            $decoded = json_decode($credentialsJson, true);
            $status['json_valid'] = json_last_error() === JSON_ERROR_NONE ? 'YES' : 'NO (' . json_last_error_msg() . ')';
        }
        
        return response()->json($status, 200, [], JSON_PRETTY_PRINT);
    }
}

