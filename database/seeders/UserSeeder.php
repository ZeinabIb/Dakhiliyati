<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all roles
        $mayorRole = Role::where('slug', 'mayor')->first();
        $mukhtarRole = Role::where('slug', 'mukhtar')->first();
        $moiUserRole = Role::where('slug', 'moi-user')->first();
        $superAdminRole = Role::where('slug', 'super-admin')->first();
        $adminRole = Role::where('slug', 'admin')->first();

        // Create Mayor users (2 users)
        if ($mayorRole) {
            $mayor1 = User::updateOrCreate(
                ['email' => 'mayor1@dakhiliyati.com'],
                [
                    'name' => 'Mayor One',
                    'username' => 'mayor1',
                    'password' => Hash::make('password123'),
                    'id_number' => 'MAYOR001',
                ]
            );
            if (!$mayor1->hasRole('mayor')) {
                $mayor1->roles()->attach($mayorRole->id);
            }

            $mayor2 = User::updateOrCreate(
                ['email' => 'mayor2@dakhiliyati.com'],
                [
                    'name' => 'Mayor Two',
                    'username' => 'mayor2',
                    'password' => Hash::make('password123'),
                    'id_number' => 'MAYOR002',
                ]
            );
            if (!$mayor2->hasRole('mayor')) {
                $mayor2->roles()->attach($mayorRole->id);
            }
        }

        // Create Mukhtar users (2 users)
        if ($mukhtarRole) {
            $mukhtar1 = User::updateOrCreate(
                ['email' => 'mukhtar1@dakhiliyati.com'],
                [
                    'name' => 'Mukhtar One',
                    'username' => 'mukhtar1',
                    'password' => Hash::make('password123'),
                    'id_number' => 'MUKHTAR001',
                ]
            );
            if (!$mukhtar1->hasRole('mukhtar')) {
                $mukhtar1->roles()->attach($mukhtarRole->id);
            }

            $mukhtar2 = User::updateOrCreate(
                ['email' => 'mukhtar2@dakhiliyati.com'],
                [
                    'name' => 'Mukhtar Two',
                    'username' => 'mukhtar2',
                    'password' => Hash::make('password123'),
                    'id_number' => 'MUKHTAR002',
                ]
            );
            if (!$mukhtar2->hasRole('mukhtar')) {
                $mukhtar2->roles()->attach($mukhtarRole->id);
            }
        }

        // Create MOI User users (2 users)
        if ($moiUserRole) {
            // MOI User 1 - Administrative Officer
            $moiUser1 = User::updateOrCreate(
                ['email' => 'moiuser1@dakhiliyati.com'],
                [
                    'name' => 'MOI User One',
                    'username' => 'moiuser1',
                    'password' => Hash::make('password123'),
                    'id_number' => 'MOIUSER001',
                    'position' => 'administrative_officer',
                ]
            );
            if (!$moiUser1->hasRole('moi-user')) {
                $moiUser1->roles()->attach($moiUserRole->id);
            }

            // MOI User 2 - Head of Division
            $moiUser2 = User::updateOrCreate(
                ['email' => 'moiuser2@dakhiliyati.com'],
                [
                    'name' => 'MOI User Two',
                    'username' => 'moiuser2',
                    'password' => Hash::make('password123'),
                    'id_number' => 'MOIUSER002',
                    'position' => 'head_of_division',
                ]
            );
            if (!$moiUser2->hasRole('moi-user')) {
                $moiUser2->roles()->attach($moiUserRole->id);
            }

            // MOI User 3 - Administrative Officer (Second Officer)
            $moiUser3 = User::updateOrCreate(
                ['email' => 'moiuser3@dakhiliyati.com'],
                [
                    'name' => 'MOI User Three',
                    'username' => 'moiuser3',
                    'password' => Hash::make('password123'),
                    'id_number' => 'MOIUSER003',
                    'position' => 'administrative_officer',
                ]
            );
            if (!$moiUser3->hasRole('moi-user')) {
                $moiUser3->roles()->attach($moiUserRole->id);
            }

            // MOI User 3 - Second Administrative Officer (for testing claiming)
            $moiUser3 = User::updateOrCreate(
                ['email' => 'moiuser3@dakhiliyati.com'],
                [
                    'name' => 'MOI User Three',
                    'username' => 'moiuser3',
                    'password' => Hash::make('password123'),
                    'id_number' => 'MOIUSER003',
                    'position' => 'administrative_officer',
                ]
            );
            if (!$moiUser3->hasRole('moi-user')) {
                $moiUser3->roles()->attach($moiUserRole->id);
            }

            // MOI User 3 - Second Administrative Officer (for testing claiming mechanism)
            $moiUser3Admin = User::updateOrCreate(
                ['email' => 'moiuser3@dakhiliyati.com'],
                [
                    'name' => 'MOI User Three',
                    'username' => 'moiuser3',
                    'password' => Hash::make('password123'),
                    'id_number' => 'MOIUSER003',
                    'position' => 'administrative_officer',
                ]
            );
            if (!$moiUser3Admin->hasRole('moi-user')) {
                $moiUser3Admin->roles()->attach($moiUserRole->id);
            }

            // Create additional MOI users for Secretary position
            $secretaryUser = User::updateOrCreate(
                ['email' => 'secretary@dakhiliyati.com'],
                [
                    'name' => 'Secretary User',
                    'username' => 'secretary',
                    'password' => Hash::make('password123'),
                    'id_number' => 'SECRETARY001',
                    'position' => 'secretary',
                ]
            );
            if (!$secretaryUser->hasRole('moi-user')) {
                $secretaryUser->roles()->attach($moiUserRole->id);
            }
        }

        // Create Super Admin users (2 users)
        if ($superAdminRole) {
            $superAdmin1 = User::updateOrCreate(
                ['email' => 'superadmin1@dakhiliyati.com'],
                [
                    'name' => 'Super Admin One',
                    'username' => 'superadmin1',
                    'password' => Hash::make('password123'),
                    'id_number' => 'SUPERADMIN001',
                ]
            );
            if (!$superAdmin1->hasRole('super-admin')) {
                $superAdmin1->roles()->attach($superAdminRole->id);
            }

            $superAdmin2 = User::updateOrCreate(
                ['email' => 'superadmin2@dakhiliyati.com'],
                [
                    'name' => 'Super Admin Two',
                    'username' => 'superadmin2',
                    'password' => Hash::make('password123'),
                    'id_number' => 'SUPERADMIN002',
                ]
            );
            if (!$superAdmin2->hasRole('super-admin')) {
                $superAdmin2->roles()->attach($superAdminRole->id);
            }
        }

        // Create Admin users (2 users)
        if ($adminRole) {
            $admin1 = User::updateOrCreate(
                ['email' => 'admin1@dakhiliyati.com'],
                [
                    'name' => 'Admin One',
                    'username' => 'admin1',
                    'password' => Hash::make('password123'),
                    'id_number' => 'ADMIN001',
                ]
            );
            if (!$admin1->hasRole('admin')) {
                $admin1->roles()->attach($adminRole->id);
            }

            $admin2 = User::updateOrCreate(
                ['email' => 'admin2@dakhiliyati.com'],
                [
                    'name' => 'Admin Two',
                    'username' => 'admin2',
                    'password' => Hash::make('password123'),
                    'id_number' => 'ADMIN002',
                ]
            );
            if (!$admin2->hasRole('admin')) {
                $admin2->roles()->attach($adminRole->id);
            }
        }
    }
}
