<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class ArabicCitizensSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get citizen role
        $citizenRole = Role::where('slug', 'citizen')->first();
        
        if (!$citizenRole) {
            $this->command->error('Citizen role not found. Please run the RoleSeeder first.');
            return;
        }

        // Arabic first names (male and female)
        $maleNames = [
            'محمد', 'أحمد', 'علي', 'حسن', 'حسين', 'خالد', 'عمر', 'يوسف', 'إبراهيم', 'محمود',
            'طارق', 'باسم', 'رامي', 'كمال', 'فادي', 'نادر', 'وسام', 'زياد', 'وليد', 'سامي',
            'جمال', 'فارس', 'نعيم', 'رامي', 'مروان', 'بشار', 'مازن', 'عاصم', 'أنس', 'تامر'
        ];

        $femaleNames = [
            'فاطمة', 'زينب', 'مريم', 'خديجة', 'عائشة', 'سارة', 'ليلى', 'نور', 'هدى', 'رنا',
            'سمر', 'لينا', 'ريم', 'دانا', 'تالا', 'يارا', 'ميرا', 'لارا', 'نورا', 'تيا',
            'ميساء', 'رانيا', 'سهام', 'نهى', 'ناديا', 'مها', 'هناء', 'سوسن', 'ليلى', 'سلمى'
        ];

        // Arabic surnames
        $surnames = [
            'الحركة', 'دياب', 'خليل', 'صالح', 'علي', 'حسن', 'حسين', 'أحمد', 'محمد', 'إبراهيم',
            'الخوري', 'الشماس', 'الخالدي', 'النجار', 'الصباغ', 'الحداد', 'الزين', 'الغريب', 'الطويل', 'القاضي',
            'المقدسي', 'البيطار', 'الخازن', 'الفرنجي', 'السبع', 'السبعلي', 'السباعي', 'السبعيني', 'السبعلي', 'السبعلي'
        ];

        // Father names
        $fatherNames = [
            'أحمد', 'محمد', 'علي', 'حسن', 'حسين', 'خالد', 'عمر', 'يوسف', 'إبراهيم', 'محمود',
            'طارق', 'باسم', 'رامي', 'كمال', 'فادي', 'نادر', 'وسام', 'زياد', 'وليد', 'سامي'
        ];

        // Mother names
        $motherNames = [
            'فاطمة', 'زينب', 'مريم', 'خديجة', 'عائشة', 'سارة', 'ليلى', 'نور', 'هدى', 'رنا',
            'سمر', 'لينا', 'ريم', 'دانا', 'تالا', 'يارا', 'ميرا', 'لارا', 'نورا', 'تيا',
            'ميساء', 'رانيا', 'سهام', 'نهى', 'ناديا', 'مها', 'هناء', 'سوسن', 'ليلى', 'سلمى'
        ];

        // Lebanese governorates
        $governorates = [
            'بيروت', 'جبل لبنان', 'الشمال', 'الجنوب', 'البقاع', 'النبطية'
        ];

        // Districts by governorate
        $districts = [
            'بيروت' => ['بيروت'],
            'جبل لبنان' => ['بعبدا', 'المتن', 'كسروان', 'جبيل', 'الشوف', 'عاليه'],
            'الشمال' => ['طرابلس', 'زغرتا', 'البترون', 'الكورة', 'بشري', 'منية الضنية', 'عكار'],
            'الجنوب' => ['صيدا', 'صور', 'جزين', 'النبطية'],
            'البقاع' => ['زحلة', 'بعلبك', 'الهرمل', 'راشيا', 'البقاع الغربي'],
            'النبطية' => ['النبطية', 'مرجعيون', 'حاصبيا', 'بنت جبيل']
        ];

        // Neighborhoods/Places
        $neighborhoods = [
            'برج البراجنة', 'الشياح', 'الدورة', 'الروشة', 'الحمرا', 'الأشرفية', 'الجميزة',
            'المنارة', 'الرملة البيضاء', 'الميناء', 'الزهراني', 'صيدا', 'صور', 'النبطية',
            'زحلة', 'بعلبك', 'طرابلس', 'زغرتا', 'جبيل', 'البترون', 'جبيل', 'بعبدا', 'عاليه'
        ];

        // Places of birth
        $placesOfBirth = [
            'بيروت', 'طرابلس', 'صيدا', 'صور', 'زحلة', 'بعلبك', 'جبيل', 'البترون', 'زغرتا',
            'برج البراجنة', 'الشياح', 'الدورة', 'الروشة', 'الحمرا', 'الأشرفية', 'الجميزة',
            'بعبدا', 'عاليه', 'النبطية', 'مرجعيون', 'حاصبيا', 'بنت جبيل'
        ];

        // Blood types
        $bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', null];

        // Marital statuses
        $maritalStatuses = [
            'أعزب' => null, // Single - no husband
            'عزباء' => null, // Single (female) - no husband
            'متزوج' => 'male', // Married - has husband name
            'متزوجة' => 'male', // Married (female) - has husband name
            'مطلق' => null, // Divorced - no husband
            'مطلقة' => null, // Divorced (female) - no husband
            'أرمل' => null, // Widowed - no husband
            'أرملة' => null, // Widowed (female) - no husband
        ];

        // Husband names (for married females)
        $husbandNames = [
            'أحمد', 'محمد', 'علي', 'حسن', 'حسين', 'خالد', 'عمر', 'يوسف', 'إبراهيم', 'محمود',
            'طارق', 'باسم', 'رامي', 'كمال', 'فادي', 'نادر', 'وسام', 'زياد', 'وليد', 'سامي'
        ];

        $this->command->info('Creating 50 Arabic citizen records...');

        for ($i = 1; $i <= 50; $i++) {
            // Determine gender
            $isMale = rand(0, 1) === 1;
            $gender = $isMale ? 'ذكر' : 'أنثى';
            
            // Select name based on gender
            $name = $isMale 
                ? $maleNames[array_rand($maleNames)]
                : $femaleNames[array_rand($femaleNames)];
            
            $surname = $surnames[array_rand($surnames)];
            $fatherName = $fatherNames[array_rand($fatherNames)];
            $motherName = $motherNames[array_rand($motherNames)];
            
            // Select governorate and district
            $governorate = $governorates[array_rand($governorates)];
            $district = $districts[$governorate][array_rand($districts[$governorate])];
            $neighborhood = $neighborhoods[array_rand($neighborhoods)];
            $placeOfBirth = $placesOfBirth[array_rand($placesOfBirth)];
            
            // Generate dates
            $birthYear = rand(1950, 2005);
            $birthMonth = rand(1, 12);
            $birthDay = rand(1, 28);
            $dateOfBirth = Carbon::create($birthYear, $birthMonth, $birthDay);
            
            // Issue date should be after birth date (at least 16 years old)
            $minIssueYear = $birthYear + 16;
            $maxIssueYear = min(2024, $minIssueYear + 20);
            $issueYear = rand($minIssueYear, $maxIssueYear);
            $issueMonth = rand(1, 12);
            $issueDay = rand(1, 28);
            $dateOfIssue = Carbon::create($issueYear, $issueMonth, $issueDay);
            
            // Generate unique ID number (10 digits, starting with 00)
            $idNumber = '00' . str_pad(rand(10000000, 99999999), 8, '0', STR_PAD_LEFT);
            
            // Ensure uniqueness
            while (User::where('id_number', $idNumber)->exists()) {
                $idNumber = '00' . str_pad(rand(10000000, 99999999), 8, '0', STR_PAD_LEFT);
            }
            
            // Generate registration number
            $registrationNumber = (string)rand(100, 9999);
            
            // Select marital status
            $maritalStatusKey = array_rand($maritalStatuses);
            $maritalStatus = $maritalStatusKey;
            $husbandName = null;
            
            // If married female, add husband name
            if (!$isMale && $maritalStatuses[$maritalStatusKey] === 'male') {
                $husbandName = $husbandNames[array_rand($husbandNames)];
            }
            
            // Select blood type
            $bloodType = $bloodTypes[array_rand($bloodTypes)];
            
            // Generate email and username
            $email = 'citizen_' . $idNumber . '@dakhiliyati.local';
            $username = 'citizen_' . $idNumber;
            
            // Create user
            $user = User::updateOrCreate(
                ['id_number' => $idNumber],
                [
                    'name' => $name,
                    'surname' => $surname,
                    'email' => $email,
                    'username' => $username,
                    'password' => Hash::make('password123'), // Default password
                    'father_name' => $fatherName,
                    'mother_name' => $motherName,
                    'place_of_birth' => $placeOfBirth,
                    'date_of_birth' => $dateOfBirth,
                    'id_number' => $idNumber,
                    'gender' => $gender,
                    'marital_status' => $maritalStatus,
                    'husband_name' => $husbandName,
                    'registration_number' => $registrationNumber,
                    'neighborhood' => $neighborhood,
                    'governorate' => $governorate,
                    'district' => $district,
                    'date_of_issue' => $dateOfIssue,
                    'blood_type' => $bloodType,
                ]
            );
            
            // Assign citizen role
            if (!$user->roles()->where('slug', 'citizen')->exists()) {
                $user->roles()->attach($citizenRole->id);
            }
            
            $this->command->info("Created citizen #{$i}: {$name} {$surname} (ID: {$idNumber})");
        }
        
        $this->command->info('✅ Successfully created 50 Arabic citizen records!');
    }
}
