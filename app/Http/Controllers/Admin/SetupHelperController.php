<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

class SetupHelperController extends AdminController
{
    public function diagnose()
    {
        $envPath = base_path('.env');
        $envExists = file_exists($envPath);
        
        $diagnosis = [
            'env_file_exists' => $envExists ? 'YES' : 'NO',
            'env_file_path' => $envPath,
        ];
        
        if ($envExists) {
            $envContent = file_get_contents($envPath);
            $hasGoogleCreds = strpos($envContent, 'GOOGLE_APPLICATION_CREDENTIALS') !== false;
            $hasGoogleJson = strpos($envContent, 'GOOGLE_CREDENTIALS_JSON') !== false;
            
            $diagnosis['has_google_creds_path'] = $hasGoogleCreds ? 'YES' : 'NO';
            $diagnosis['has_google_creds_json'] = $hasGoogleJson ? 'YES' : 'NO';
            
            if ($hasGoogleCreds) {
                preg_match('/GOOGLE_APPLICATION_CREDENTIALS=(.+)/', $envContent, $matches);
                $credPath = isset($matches[1]) ? trim($matches[1]) : '';
                $diagnosis['credentials_path_value'] = $credPath;
                $diagnosis['credentials_file_exists'] = file_exists($credPath) ? 'YES' : 'NO';
            }
        }
        
        // Check config
        $diagnosis['config_credentials_path'] = config('services.google.credentials_path') ?: 'NOT SET';
        $diagnosis['config_credentials_json'] = config('services.google.credentials_json') ? 'SET' : 'NOT SET';
        
        return response()->json($diagnosis, 200, [], JSON_PRETTY_PRINT);
    }
    
    public function showInstructions()
    {
        $envPath = base_path('.env');
        $exampleLine = 'GOOGLE_APPLICATION_CREDENTIALS=' . base_path('storage/app/google-credentials.json');
        
        return view('admin.id-reader.setup', [
            'envPath' => $envPath,
            'exampleLine' => $exampleLine
        ]);
    }
}

