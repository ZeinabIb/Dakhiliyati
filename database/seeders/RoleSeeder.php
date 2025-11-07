<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Citizen',
                'slug' => 'citizen',
                'description' => 'Regular citizen user',
            ],
            [
                'name' => 'MOI Employee',
                'slug' => 'moi',
                'description' => 'Ministry of Interior employee',
            ],
            [
                'name' => 'Mayor',
                'slug' => 'mayor',
                'description' => 'Mayor role',
            ],
            [
                'name' => 'Super Admin',
                'slug' => 'super_admin',
                'description' => 'Super administrator with full access',
            ],
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Administrator role',
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
