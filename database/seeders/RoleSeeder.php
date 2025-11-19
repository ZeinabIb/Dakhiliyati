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
                'name' => 'Mayor',
                'slug' => 'mayor',
                'description' => 'Mayors who can approve and manage documents in their jurisdiction',
            ],
            [
                'name' => 'Mukhtar',
                'slug' => 'mukhtar',
                'description' => 'Mukhtars who can process and verify local documents',
            ],
            [
                'name' => 'MOI User',
                'slug' => 'moi-user',
                'description' => 'Ministry of Interior users who manage and process citizen documents',
            ],
            [
                'name' => 'Super Admin',
                'slug' => 'super-admin',
                'description' => 'Super administrators with full system access and control',
            ],
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Administrators who can manage users, documents, and system settings',
            ],
            [
                'name' => 'Citizen',
                'slug' => 'citizen',
                'description' => 'Regular citizens who can request documents and access their personal information',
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
