<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\CriminalRecord;
use App\Models\DocumentRequest;
use App\Models\DocumentTemplate;
use Illuminate\Support\Facades\Hash;

class WorkflowTestSeeder extends Seeder
{

    /**
     * Run the database seeds.
     * Creates test data for workflow testing:
     * - Test citizen with/without criminal records
     * - Document requests in various stages
     */
    public function run(): void
    {
        // Get or create citizen role
        $citizenRole = \App\Models\Role::where('slug', 'citizen')->first();
        
        if (!$citizenRole) {
            $this->command->error('Citizen role not found. Please run RoleSeeder first.');
            return;
        }

        // Create test citizen WITHOUT criminal records
        $citizen1 = User::updateOrCreate(
            ['email' => 'citizen1@test.com'],
            [
                'name' => 'Test Citizen One',
                'username' => 'citizen1',
                'password' => Hash::make('password123'),
                'id_number' => 'CITIZEN001',
                'date_of_birth' => '1990-01-15',
                'place_of_birth' => 'Beirut',
                'governorate' => 'Beirut',
            ]
        );
        
        if (!$citizen1->hasRole('citizen')) {
            $citizen1->roles()->attach($citizenRole->id);
        }

        // Create test citizen WITH criminal records
        $citizen2 = User::updateOrCreate(
            ['email' => 'citizen2@test.com'],
            [
                'name' => 'Test Citizen Two',
                'username' => 'citizen2',
                'password' => Hash::make('password123'),
                'id_number' => 'CITIZEN002',
                'date_of_birth' => '1985-05-20',
                'place_of_birth' => 'Tripoli',
                'governorate' => 'North Lebanon',
            ]
        );
        
        if (!$citizen2->hasRole('citizen')) {
            $citizen2->roles()->attach($citizenRole->id);
        }

        // Add criminal records to citizen2
        CriminalRecord::updateOrCreate(
            [
                'user_id' => $citizen2->id,
                'judgment_date' => '2020-03-15',
            ],
            [
                'court_name' => 'Beirut Criminal Court',
                'crime_type_and_sentence' => 'Theft - 6 months imprisonment',
            ]
        );

        CriminalRecord::updateOrCreate(
            [
                'user_id' => $citizen2->id,
                'judgment_date' => '2022-07-10',
            ],
            [
                'court_name' => 'Mount Lebanon Court',
                'crime_type_and_sentence' => 'Assault - 1 year probation',
            ]
        );

        // Get criminal record template
        $template = DocumentTemplate::where('slug', 'criminal-record-certificate')->first();

        if (!$template) {
            $this->command->warn('⚠️  Criminal Record Certificate template not found. Please create it first.');
            return;
        }

        $workflowService = app(\App\Services\WorkflowService::class);
        $requests = [];

        // Create 5 more test citizens with various scenarios
        $testCitizens = [];
        for ($i = 3; $i <= 7; $i++) {
            $testCitizens[] = User::updateOrCreate(
                ['email' => "citizen{$i}@test.com"],
                [
                    'name' => "Test Citizen {$i}",
                    'username' => "citizen{$i}",
                    'password' => Hash::make('password123'),
                    'id_number' => "CITIZEN" . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'date_of_birth' => now()->subYears(25 + $i)->format('Y-m-d'),
                    'place_of_birth' => ['Beirut', 'Tripoli', 'Sidon', 'Tyre', 'Jounieh'][$i - 3],
                    'governorate' => ['Beirut', 'North Lebanon', 'South Lebanon', 'Mount Lebanon', 'Mount Lebanon'][$i - 3],
                ]
            );
            
            if (!$testCitizens[count($testCitizens) - 1]->hasRole('citizen')) {
                $testCitizens[count($testCitizens) - 1]->roles()->attach($citizenRole->id);
            }
        }

        // Add criminal records to some of the new citizens
        // Citizen 3 - Has 1 record
        CriminalRecord::updateOrCreate(
            [
                'user_id' => $testCitizens[0]->id,
                'judgment_date' => '2021-06-15',
            ],
            [
                'court_name' => 'Beirut Criminal Court',
                'crime_type_and_sentence' => 'Traffic violation - Fine',
            ]
        );

        // Citizen 5 - Has 2 records
        CriminalRecord::updateOrCreate(
            [
                'user_id' => $testCitizens[2]->id,
                'judgment_date' => '2019-11-20',
            ],
            [
                'court_name' => 'Mount Lebanon Court',
                'crime_type_and_sentence' => 'Property damage - Community service',
            ]
        );
        CriminalRecord::updateOrCreate(
            [
                'user_id' => $testCitizens[2]->id,
                'judgment_date' => '2023-02-10',
            ],
            [
                'court_name' => 'Beirut Court',
                'crime_type_and_sentence' => 'Disorderly conduct - Warning',
            ]
        );

        // Create document requests for all citizens
        $allCitizens = array_merge([$citizen1, $citizen2], $testCitizens);
        
        foreach ($allCitizens as $index => $citizen) {
            $requestNumber = $citizen->documentRequests()
                ->where('document_template_id', $template->id)
                ->count() + 1;

            $request = DocumentRequest::create([
                'user_id' => $citizen->id,
                'document_template_id' => $template->id,
                'location' => $citizen->governorate ?? 'Beirut',
                'request_number' => $requestNumber,
                'process_code' => DocumentRequest::generateProcessCode(),
                'payment_status' => 'completed',
                'payment_amount' => 50000,
                'payment_completed_at' => now()->subHours(rand(1, 48)), // Random time in last 48 hours
                'status' => 'ministry_review',
                'data' => [],
            ]);

            // Initialize workflow
            $workflowService->initializeCriminalRecordWorkflow($request);
            $requests[] = $request;
        }

        $this->command->info('✅ Test data created successfully!');
        $this->command->info('');
        $this->command->info('Test Citizens Created:');
        $this->command->info('  Citizen 1 (No Records): citizen1@test.com / password123');
        $this->command->info('  Citizen 2 (2 Records): citizen2@test.com / password123');
        $this->command->info('  Citizen 3 (1 Record): citizen3@test.com / password123');
        $this->command->info('  Citizen 4 (No Records): citizen4@test.com / password123');
        $this->command->info('  Citizen 5 (2 Records): citizen5@test.com / password123');
        $this->command->info('  Citizen 6 (No Records): citizen6@test.com / password123');
        $this->command->info('  Citizen 7 (No Records): citizen7@test.com / password123');
        $this->command->info('');
        $this->command->info('Document Requests Created: ' . count($requests));
        foreach ($requests as $idx => $req) {
            $this->command->info('  Request ' . ($idx + 1) . ': ' . $req->process_code . ' (Citizen: ' . $req->user->name . ')');
        }
        $this->command->info('');
        $this->command->info('You can now login as Administrative Officer and test the workflow!');
    }
}

