<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class AddGoogleConfig extends Command
{
    protected $signature = 'google:add-config';
    protected $description = 'Show exact line to add to .env file for Google Cloud Vision API';

    public function handle()
    {
        $envPath = base_path('.env');
        $credPath = base_path('storage/app/google-credentials.json');
        
        $this->info('═══════════════════════════════════════════════════════════');
        $this->info('  ADD GOOGLE CLOUD CREDENTIALS TO .env FILE');
        $this->info('═══════════════════════════════════════════════════════════');
        $this->newLine();
        
        $this->info("1. Open this file in a text editor:");
        $this->line("   {$envPath}");
        $this->newLine();
        
        $this->info("2. Add this EXACT line at the end of the file:");
        $this->line("   GOOGLE_APPLICATION_CREDENTIALS={$credPath}");
        $this->newLine();
        
        $this->info("3. Save the file");
        $this->newLine();
        
        $this->info("4. Get Google Cloud credentials:");
        $this->line("   - Go to: https://console.cloud.google.com/");
        $this->line("   - Enable Cloud Vision API");
        $this->line("   - Create service account");
        $this->line("   - Download JSON key");
        $this->line("   - Save as: {$credPath}");
        $this->newLine();
        
        $this->info("5. Run these commands:");
        $this->line("   php artisan config:clear");
        $this->line("   php artisan google:check");
        $this->newLine();
        
        $this->warn("⚠️  IMPORTANT: You MUST manually add the line to .env file!");
        $this->warn("   This command cannot edit .env automatically for security reasons.");
        $this->newLine();
        
        // Check if already exists
        if (file_exists($envPath)) {
            $content = file_get_contents($envPath);
            if (strpos($content, 'GOOGLE_APPLICATION_CREDENTIALS') !== false) {
                $this->info("✅ Found GOOGLE_APPLICATION_CREDENTIALS in .env!");
            } else {
                $this->error("❌ GOOGLE_APPLICATION_CREDENTIALS NOT found in .env");
                $this->newLine();
                $this->line("Copy this line:");
                $this->comment("GOOGLE_APPLICATION_CREDENTIALS={$credPath}");
            }
        }
        
        return 0;
    }
}

