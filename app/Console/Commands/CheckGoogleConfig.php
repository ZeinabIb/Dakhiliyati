<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckGoogleConfig extends Command
{
    protected $signature = 'google:check';
    protected $description = 'Check Google Cloud Vision API configuration';

    public function handle()
    {
        $this->info('=== Google Cloud Vision API Configuration Check ===');
        $this->newLine();
        
        // Check .env file
        $envPath = base_path('.env');
        $this->info("1. Checking .env file: {$envPath}");
        
        if (!file_exists($envPath)) {
            $this->error('   ❌ .env file NOT FOUND!');
            return 1;
        }
        
        $this->info('   ✅ .env file exists');
        
        $envContent = file_get_contents($envPath);
        $hasGoogleCreds = strpos($envContent, 'GOOGLE_APPLICATION_CREDENTIALS') !== false;
        $hasGoogleJson = strpos($envContent, 'GOOGLE_CREDENTIALS_JSON') !== false;
        
        $this->newLine();
        $this->info('2. Checking for credentials in .env:');
        
        if ($hasGoogleCreds) {
            $this->info('   ✅ GOOGLE_APPLICATION_CREDENTIALS found');
            preg_match('/GOOGLE_APPLICATION_CREDENTIALS=(.+)/', $envContent, $matches);
            $credPath = isset($matches[1]) ? trim($matches[1]) : '';
            if ($credPath) {
                $this->info("   Path: {$credPath}");
                if (file_exists($credPath)) {
                    $this->info('   ✅ Credentials file exists');
                } else {
                    $this->error('   ❌ Credentials file NOT FOUND at that path!');
                }
            }
        } elseif ($hasGoogleJson) {
            $this->info('   ✅ GOOGLE_CREDENTIALS_JSON found');
        } else {
            $this->error('   ❌ NO Google credentials found in .env file!');
            $this->newLine();
            $this->warn('   TO FIX: Add this line to your .env file:');
            $examplePath = base_path('storage/app/google-credentials.json');
            $this->line("   GOOGLE_APPLICATION_CREDENTIALS={$examplePath}");
        }
        
        $this->newLine();
        $this->info('3. Checking config cache:');
        $configPath = config('services.google.credentials_path');
        $configJson = config('services.google.credentials_json');
        
        if ($configPath) {
            $this->info("   Config path: {$configPath}");
        } elseif ($configJson) {
            $this->info('   Config JSON: SET');
        } else {
            $this->error('   ❌ Config not loaded');
            $this->warn('   Run: php artisan config:clear');
        }
        
        $this->newLine();
        return 0;
    }
}

