<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class ZahraaFamilySeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('ar_SA');
        $citizenRole = Role::where('slug', 'citizen')->first();

        if (!$citizenRole) {
            $this->command->error('Citizen role not found. Please run RoleSeeder first.');
            return;
        }

        $this->command->info('Creating family for Zahraa (زهراء)...');

        // Find or create Zahraa
        $zahraa = User::where('id_number', '0044202695')->first();
        
        if (!$zahraa) {
            $this->command->info('Creating Zahraa user...');
            $zahraa = User::create([
                'name' => 'زهراء',
                'surname' => 'دياب',
                'email' => 'zahraa_0044202695@dakhiliyati.local',
                'username' => 'zahraa_0044202695',
                'password' => Hash::make('password123'),
                'father_name' => 'أحمد',
                'mother_name' => 'فاطمة',
                'place_of_birth' => 'بيروت',
                'date_of_birth' => $faker->dateTimeBetween('-30 years', '-20 years')->format('Y-m-d'),
                'id_number' => '0044202695',
                'gender' => 'أنثى',
                'marital_status' => 'عزباء',
                'registration_number' => $faker->randomNumber(4),
                'neighborhood' => 'الشياح',
                'governorate' => 'بيروت',
                'district' => 'بيروت',
                'date_of_issue' => $faker->dateTimeBetween('-14 years', 'now')->format('Y-m-d'),
                'blood_type' => $faker->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
                'email_verified_at' => now(),
            ]);
            $zahraa->roles()->attach($citizenRole);
            $this->command->info("  ✓ Created Zahraa: زهراء دياب (ID: 0044202695)");
        } else {
            // Update Zahraa's family data to match siblings
            $zahraa->update([
                'father_name' => 'أحمد',
                'mother_name' => 'فاطمة',
                'surname' => 'دياب',
            ]);
            $this->command->info("  ✓ Found existing Zahraa: {$zahraa->name} {$zahraa->surname} (ID: {$zahraa->id_number})");
        }

        // Get family data from Zahraa
        $fatherName = $zahraa->father_name ?? 'أحمد';
        $motherName = $zahraa->mother_name ?? 'فاطمة';
        $surname = $zahraa->surname ?? 'دياب';
        $governorate = $zahraa->governorate ?? 'بيروت';
        $district = $zahraa->district ?? 'بيروت';
        $neighborhood = $zahraa->neighborhood ?? 'الشياح';

        $this->command->info("  Family data: Father={$fatherName}, Mother={$motherName}, Surname={$surname}");

        // Create Brothers (أخ)
        $brotherNames = ['علي', 'حسن', 'حسين', 'يوسف', 'فادي', 'رامي', 'طارق', 'زياد'];
        $numBrothers = 2;
        
        for ($i = 0; $i < $numBrothers; $i++) {
            $brotherIdNumber = '00' . str_pad(44202696 + $i, 8, '0', STR_PAD_LEFT);
            
            // Check if already exists
            $existingBrother = User::where('id_number', $brotherIdNumber)->first();
            if ($existingBrother) {
                $this->command->info("  ⚠ Brother with ID {$brotherIdNumber} already exists, skipping...");
                continue;
            }

            $brotherName = $brotherNames[$i % count($brotherNames)];
            $brotherDateOfBirth = $faker->dateTimeBetween('-35 years', '-18 years')->format('Y-m-d');
            $brotherDateOfIssue = $faker->dateTimeBetween($brotherDateOfBirth, 'now')->format('Y-m-d');
            $minIssueDate = (new \DateTime($brotherDateOfBirth))->modify('+16 years');
            $actualIssueDate = new \DateTime($brotherDateOfIssue);
            if ($actualIssueDate < $minIssueDate) {
                $brotherDateOfIssue = $minIssueDate->format('Y-m-d');
            }

            $brother = User::create([
                'name' => $brotherName,
                'surname' => $surname,
                'email' => 'brother' . ($i + 1) . '_' . $brotherIdNumber . '@dakhiliyati.local',
                'username' => 'brother' . ($i + 1) . '_' . $brotherIdNumber,
                'password' => Hash::make('password123'),
                'father_name' => $fatherName, // Same as Zahraa's father
                'mother_name' => $motherName, // Same as Zahraa's mother
                'place_of_birth' => $neighborhood,
                'date_of_birth' => $brotherDateOfBirth,
                'id_number' => $brotherIdNumber,
                'gender' => 'ذكر',
                'marital_status' => 'أعزب',
                'registration_number' => $faker->randomNumber(4),
                'neighborhood' => $neighborhood,
                'governorate' => $governorate,
                'district' => $district,
                'date_of_issue' => $brotherDateOfIssue,
                'blood_type' => $faker->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
                'email_verified_at' => now(),
            ]);
            $brother->roles()->attach($citizenRole);
            $this->command->info("  ✓ Created Brother: {$brotherName} {$surname} (ID: {$brotherIdNumber})");
        }

        // Create Sisters (أخت)
        $sisterNames = ['مريم', 'زينب', 'ليلى', 'نورا', 'رانيا', 'سلمى', 'دانا', 'تيا'];
        $numSisters = 2;
        
        for ($i = 0; $i < $numSisters; $i++) {
            $sisterIdNumber = '00' . str_pad(44202698 + $i, 8, '0', STR_PAD_LEFT);
            
            // Check if already exists
            $existingSister = User::where('id_number', $sisterIdNumber)->first();
            if ($existingSister) {
                $this->command->info("  ⚠ Sister with ID {$sisterIdNumber} already exists, skipping...");
                continue;
            }

            $sisterName = $sisterNames[$i % count($sisterNames)];
            // Make sure we don't use Zahraa's name
            if ($sisterName === 'زهراء') {
                $sisterName = $sisterNames[($i + 1) % count($sisterNames)];
            }
            
            $sisterDateOfBirth = $faker->dateTimeBetween('-35 years', '-18 years')->format('Y-m-d');
            $sisterDateOfIssue = $faker->dateTimeBetween($sisterDateOfBirth, 'now')->format('Y-m-d');
            $minIssueDate = (new \DateTime($sisterDateOfBirth))->modify('+16 years');
            $actualIssueDate = new \DateTime($sisterDateOfIssue);
            if ($actualIssueDate < $minIssueDate) {
                $sisterDateOfIssue = $minIssueDate->format('Y-m-d');
            }

            $sister = User::create([
                'name' => $sisterName,
                'surname' => $surname,
                'email' => 'sister' . ($i + 1) . '_' . $sisterIdNumber . '@dakhiliyati.local',
                'username' => 'sister' . ($i + 1) . '_' . $sisterIdNumber,
                'password' => Hash::make('password123'),
                'father_name' => $fatherName, // Same as Zahraa's father
                'mother_name' => $motherName, // Same as Zahraa's mother
                'place_of_birth' => $neighborhood,
                'date_of_birth' => $sisterDateOfBirth,
                'id_number' => $sisterIdNumber,
                'gender' => 'أنثى',
                'marital_status' => 'عزباء',
                'registration_number' => $faker->randomNumber(4),
                'neighborhood' => $neighborhood,
                'governorate' => $governorate,
                'district' => $district,
                'date_of_issue' => $sisterDateOfIssue,
                'blood_type' => $faker->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
                'email_verified_at' => now(),
            ]);
            $sister->roles()->attach($citizenRole);
            $this->command->info("  ✓ Created Sister: {$sisterName} {$surname} (ID: {$sisterIdNumber})");
        }

        $this->command->info('');
        $this->command->info('✅ Family created successfully!');
        $this->command->info('');
        $this->command->info('Summary:');
        $this->command->info("  - Zahraa: زهراء {$surname} (ID: 0044202695)");
        $this->command->info("  - Father Name: {$fatherName}");
        $this->command->info("  - Mother Name: {$motherName}");
        $this->command->info("  - Surname: {$surname}");
        $this->command->info("  - All siblings share the same father_name, mother_name, and surname");
        $this->command->info("  - You can now verify relationships using the ID numbers!");
    }
}

