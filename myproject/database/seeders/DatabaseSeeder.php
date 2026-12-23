<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $roles = [
            'super_admin' => 'Super Admin',
            'system_admin' => 'System Admin',
            'ldmed_chief' => 'LDMED Chief',
            'ldmed_employee' => 'LDMED Employee',
            'lgu' => 'LGU',
        ];

        foreach ($roles as $roleId => $roleName) {
            UserRole::updateOrCreate(
                ['User_Role_ID' => $roleId],
                ['Role_Name' => $roleName],
            );
        }

        $testUsers = [
            [
                'User_ID' => 'test-user',
                'First_Name' => 'Test',
                'Surname' => 'Employee',
                'Email' => 'test@example.com',
                'User_Role_ID' => 'ldmed_employee',
            ],
            [
                'User_ID' => 'test-superadmin',
                'First_Name' => 'Test',
                'Surname' => 'Super Admin',
                'Email' => 'superadmin@example.com',
                'User_Role_ID' => 'super_admin',
            ],
            [
                'User_ID' => 'test-systemadmin',
                'First_Name' => 'Test',
                'Surname' => 'System Admin',
                'Email' => 'systemadmin@example.com',
                'User_Role_ID' => 'system_admin',
            ],
            [
                'User_ID' => 'test-chief',
                'First_Name' => 'Test',
                'Surname' => 'Chief',
                'Email' => 'chief@example.com',
                'User_Role_ID' => 'ldmed_chief',
            ],
            [
                'User_ID' => 'test-lgu',
                'First_Name' => 'Test',
                'Surname' => 'LGU',
                'Email' => 'lgu@example.com',
                'User_Role_ID' => 'lgu',
            ],
        ];

        foreach ($testUsers as $testUser) {
            User::updateOrCreate(
                ['Email' => $testUser['Email']],
                array_merge([
                    'Middle_Name' => null,
                    'Suffix_Name' => null,
                    'User_Address' => 'Development test account',
                    'Phone_Number' => '0000000000',
                    'Password' => 'password',
                    'LGU_ID' => null,
                    'Account_Status' => 'Active',
                ], $testUser),
            );
        }
    }
}
