<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class CustomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('ar_SA');
        $citizenRole = Role::where('slug', 'citizen')->first();

        if (!$citizenRole) {
            $this->command->error('Citizen role not found. Please run RoleSeeder first.');
            return;
        }

        $this->command->info('Creating family for Zahraa (زهراء) with surname "دياب الحركة"...');

        // Find Zahraa (don't modify)
        $zahraa = User::where('id_number', '0044202695')->first();
        
        if (!$zahraa) {
            $this->command->error('Zahraa (ID: 0044202695) not found. Please create this user first.');
            return;
        }

        // Get family data from Zahraa (use existing data)
        $fatherName = $zahraa->father_name ?? 'أحمد';
        $motherName = $zahraa->mother_name ?? 'احسان';
        $surname = $zahraa->surname ?? 'دياب الحركة';
        $governorate = $zahraa->governorate ?? 'بيروت';
        $district = $zahraa->district ?? 'بيروت';
        $neighborhood = $zahraa->neighborhood ?? 'الشياح';
        
        $this->command->info("  Found Zahraa: {$zahraa->name} {$zahraa->surname} (ID: {$zahraa->id_number})");

        $this->command->info("  Family data: Father={$fatherName}, Mother={$motherName}, Surname={$surname}");

        // Create Brothers (أخ)
        $brotherNames = ['علي', 'حسن', 'حسين', 'يوسف', 'فادي', 'رامي', 'طارق', 'زياد', 'جمال', 'عمر', 'وسام', 'نادر', 'باسم', 'كمال'];
        $numBrothers = 5; // Create 5 new brothers
        
        $brotherCounter = 0;
        $idCounter = 44202702; // Start from a new ID range to avoid conflicts
        
        while ($brotherCounter < $numBrothers) {
            $brotherIdNumber = '00' . str_pad($idCounter, 8, '0', STR_PAD_LEFT);
            
            // Check if already exists - skip if exists
            $existingBrother = User::where('id_number', $brotherIdNumber)->first();
            if ($existingBrother) {
                $idCounter++;
                continue;
            }

            $brotherName = $brotherNames[$brotherCounter % count($brotherNames)];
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
                'email' => 'brother' . ($brotherCounter + 1) . '_' . $brotherIdNumber . '@dakhiliyati.local',
                'username' => 'brother' . ($brotherCounter + 1) . '_' . $brotherIdNumber,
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
            $brotherCounter++;
            $idCounter++;
        }

        // Create Sisters (أخت)
        $sisterNames = ['مريم', 'زينب', 'ليلى', 'نورا', 'رانيا', 'سلمى', 'دانا', 'تيا', 'ميساء', 'سمر', 'هناء', 'سوسن', 'نهى', 'ناديا'];
        $numSisters = 5; // Create 5 new sisters
        
        $sisterCounter = 0;
        $idCounter = 44202707; // Start from a new ID range to avoid conflicts
        
        while ($sisterCounter < $numSisters) {
            $sisterIdNumber = '00' . str_pad($idCounter, 8, '0', STR_PAD_LEFT);
            
            // Check if already exists - skip if exists
            $existingSister = User::where('id_number', $sisterIdNumber)->first();
            if ($existingSister) {
                $idCounter++;
                continue;
            }

            $sisterName = $sisterNames[$sisterCounter % count($sisterNames)];
            // Make sure we don't use Zahraa's name
            if ($sisterName === 'زهراء') {
                $sisterName = $sisterNames[($sisterCounter + 1) % count($sisterNames)];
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
                'email' => 'sister' . ($sisterCounter + 1) . '_' . $sisterIdNumber . '@dakhiliyati.local',
                'username' => 'sister' . ($sisterCounter + 1) . '_' . $sisterIdNumber,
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
            $sisterCounter++;
            $idCounter++;
        }

        $this->command->info('');
        $this->command->info('✅ New family members created successfully!');
        $this->command->info('');
        $this->command->info('Summary:');
        $this->command->info("  - Zahraa: {$zahraa->name} {$zahraa->surname} (ID: {$zahraa->id_number}) - Not modified");
        $this->command->info("  - Father Name: {$fatherName}");
        $this->command->info("  - Mother Name: {$motherName}");
        $this->command->info("  - Surname: {$surname}");
        $this->command->info("  - New Brothers created: {$numBrothers}");
        $this->command->info("  - New Sisters created: {$numSisters}");
        $this->command->info("  - All new siblings share the same father_name, mother_name, and surname as Zahraa");
        $this->command->info("  - You can now verify relationships using the ID numbers!");
    }
}
