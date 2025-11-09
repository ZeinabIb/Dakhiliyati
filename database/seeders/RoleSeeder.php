<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use Illuminate\Support\Str;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'MOI',
                'slug' => 'moi',
                'description' => 'Ministry of Interior - Government officials who manage and process citizen documents',
            ],
            [
                'name' => 'Citizen',
                'slug' => 'citizen',
                'description' => 'Regular citizens who can request documents and access their personal information',
            ],
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Administrators who can manage users, documents, and system settings',
            ],
            [
                'name' => 'Super Admin',
                'slug' => 'super-admin',
                'description' => 'Super administrators with full system access and control',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                $role
            );
        }
    }
}
