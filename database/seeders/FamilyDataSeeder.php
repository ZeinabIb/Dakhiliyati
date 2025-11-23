<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class FamilyDataSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('ar_SA');
        $citizenRole = Role::where('slug', 'citizen')->first();

        if (!$citizenRole) {
            $this->command->error('Citizen role not found. Please run RoleSeeder first.');
            return;
        }

        $this->command->info('Creating 2 complete families...');

        // Family 1: Al-Haraka Family
        $this->createFamily(
            $faker,
            $citizenRole,
            'الحركة',
            'محمد',
            'فاطمة',
            'بيروت',
            'جبل لبنان',
            'الشياح',
            2, // 2 children
            'Family 1: Al-Haraka'
        );

        // Family 2: Diab Family
        $this->createFamily(
            $faker,
            $citizenRole,
            'دياب',
            'أحمد',
            'زينب',
            'جبل لبنان',
            'المتن',
            'الضاحية',
            3, // 3 children
            'Family 2: Diab'
        );

        $this->command->info('✅ Successfully created 2 complete families!');
    }

    private function createFamily($faker, $citizenRole, $surname, $fatherFirstName, $motherFirstName, $governorate, $district, $neighborhood, $numChildren, $familyLabel)
    {
        $this->command->info("Creating {$familyLabel}...");

        // Generate unique ID numbers
        $baseId = $faker->unique()->randomNumber(8, true);
        
        // Create Father
        $fatherIdNumber = '00' . str_pad($baseId, 8, '0', STR_PAD_LEFT);
        $fatherDateOfBirth = $faker->dateTimeBetween('-60 years', '-45 years')->format('Y-m-d');
        $fatherDateOfIssue = $faker->dateTimeBetween($fatherDateOfBirth, 'now')->format('Y-m-d');
        $minIssueDate = (new \DateTime($fatherDateOfBirth))->modify('+16 years');
        $actualIssueDate = new \DateTime($fatherDateOfIssue);
        if ($actualIssueDate < $minIssueDate) {
            $fatherDateOfIssue = $minIssueDate->format('Y-m-d');
        }

        $father = User::create([
            'name' => $fatherFirstName,
            'surname' => $surname,
            'email' => 'father_' . $fatherIdNumber . '@dakhiliyati.local',
            'username' => 'father_' . $fatherIdNumber,
            'password' => Hash::make('password123'),
            'father_name' => $faker->randomElement(['علي', 'حسن', 'حسين', 'يوسف']),
            'mother_name' => $faker->randomElement(['مريم', 'خديجة', 'عائشة', 'فاطمة']) . ' ' . $surname,
            'place_of_birth' => $neighborhood,
            'date_of_birth' => $fatherDateOfBirth,
            'id_number' => $fatherIdNumber,
            'gender' => 'ذكر',
            'marital_status' => 'متزوج',
            'registration_number' => $faker->randomNumber(4),
            'neighborhood' => $neighborhood,
            'governorate' => $governorate,
            'district' => $district,
            'date_of_issue' => $fatherDateOfIssue,
            'blood_type' => $faker->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
            'email_verified_at' => now(),
        ]);
        $father->roles()->attach($citizenRole);
        $this->command->info("  ✓ Created Father: {$fatherFirstName} {$surname} (ID: {$fatherIdNumber})");

        // Create Mother
        $motherIdNumber = '00' . str_pad($baseId + 1, 8, '0', STR_PAD_LEFT);
        $motherDateOfBirth = $faker->dateTimeBetween('-55 years', '-40 years')->format('Y-m-d');
        $motherDateOfIssue = $faker->dateTimeBetween($motherDateOfBirth, 'now')->format('Y-m-d');
        $minIssueDate = (new \DateTime($motherDateOfBirth))->modify('+16 years');
        $actualIssueDate = new \DateTime($motherDateOfIssue);
        if ($actualIssueDate < $minIssueDate) {
            $motherDateOfIssue = $minIssueDate->format('Y-m-d');
        }

        $motherMaidenSurname = $faker->randomElement(['خليل', 'صالح', 'السبع', 'الخوري']);
        
        $mother = User::create([
            'name' => $motherFirstName,
            'surname' => $surname, // Takes husband's surname after marriage
            'email' => 'mother_' . $motherIdNumber . '@dakhiliyati.local',
            'username' => 'mother_' . $motherIdNumber,
            'password' => Hash::make('password123'),
            'father_name' => $faker->randomElement(['خليل', 'صالح', 'إبراهيم', 'عبدالله']),
            'mother_name' => $faker->randomElement(['مريم', 'خديجة', 'عائشة']) . ' ' . $motherMaidenSurname,
            'place_of_birth' => $neighborhood,
            'date_of_birth' => $motherDateOfBirth,
            'id_number' => $motherIdNumber,
            'gender' => 'أنثى',
            'marital_status' => 'متزوجة',
            'husband_name' => $fatherFirstName . ' ' . $surname,
            'registration_number' => $faker->randomNumber(4),
            'neighborhood' => $neighborhood,
            'governorate' => $governorate,
            'district' => $district,
            'date_of_issue' => $motherDateOfIssue,
            'blood_type' => $faker->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
            'email_verified_at' => now(),
        ]);
        $mother->roles()->attach($citizenRole);
        $this->command->info("  ✓ Created Mother: {$motherFirstName} {$surname} (ID: {$motherIdNumber})");

        // Create Children
        $maleNames = ['علي', 'حسن', 'حسين', 'يوسف', 'فادي', 'رامي', 'طارق', 'زياد'];
        $femaleNames = ['مريم', 'زينب', 'ليلى', 'نورا', 'رانيا', 'سلمى', 'دانا', 'تيا'];
        
        for ($i = 0; $i < $numChildren; $i++) {
            $childIdNumber = '00' . str_pad($baseId + 2 + $i, 8, '0', STR_PAD_LEFT);
            $isMale = $faker->boolean(50);
            $childName = $isMale ? $faker->randomElement($maleNames) : $faker->randomElement($femaleNames);
            $childGender = $isMale ? 'ذكر' : 'أنثى';
            $childDateOfBirth = $faker->dateTimeBetween('-25 years', '-18 years')->format('Y-m-d');
            $childDateOfIssue = $faker->dateTimeBetween($childDateOfBirth, 'now')->format('Y-m-d');
            $minIssueDate = (new \DateTime($childDateOfBirth))->modify('+16 years');
            $actualIssueDate = new \DateTime($childDateOfIssue);
            if ($actualIssueDate < $minIssueDate) {
                $childDateOfIssue = $minIssueDate->format('Y-m-d');
            }

            $child = User::create([
                'name' => $childName,
                'surname' => $surname,
                'email' => 'child' . ($i + 1) . '_' . $childIdNumber . '@dakhiliyati.local',
                'username' => 'child' . ($i + 1) . '_' . $childIdNumber,
                'password' => Hash::make('password123'),
                'father_name' => $fatherFirstName, // Same as father's name
                'mother_name' => $motherFirstName, // Same as mother's name
                'place_of_birth' => $neighborhood,
                'date_of_birth' => $childDateOfBirth,
                'id_number' => $childIdNumber,
                'gender' => $childGender,
                'marital_status' => $isMale ? 'أعزب' : 'عزباء',
                'registration_number' => $faker->randomNumber(4),
                'neighborhood' => $neighborhood,
                'governorate' => $governorate,
                'district' => $district,
                'date_of_issue' => $childDateOfIssue,
                'blood_type' => $faker->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
                'email_verified_at' => now(),
            ]);
            $child->roles()->attach($citizenRole);
            $genderLabel = $isMale ? 'Son' : 'Daughter';
            $this->command->info("  ✓ Created {$genderLabel}: {$childName} {$surname} (ID: {$childIdNumber})");
        }

        $this->command->info("  ✅ {$familyLabel} completed!");
        $this->command->line('');
    }
}
