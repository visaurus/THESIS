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

        $this->call(NcrLguSeeder::class);

        $testUsers = [
            [
                'First_Name' => 'Test',
                'Surname' => 'Employee',
                'Email' => 'test@example.com',
                'User_Role_ID' => 'ldmed_employee',
            ],
            [
                'First_Name' => 'Test',
                'Surname' => 'Super Admin',
                'Email' => 'superadmin@example.com',
                'User_Role_ID' => 'super_admin',
            ],
            [
                'First_Name' => 'Test',
                'Surname' => 'System Admin',
                'Email' => 'systemadmin@example.com',
                'User_Role_ID' => 'system_admin',
            ],
            [
                'First_Name' => 'Test',
                'Surname' => 'Chief',
                'Email' => 'chief@example.com',
                'User_Role_ID' => 'ldmed_chief',
            ],
            [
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

        # TEMPORARY ACCOUNT ONLY

        $davidPassword = env('DAVID_SANTOS_SEED_PASSWORD');

        if (! is_string($davidPassword) || $davidPassword === '') {
            $this->command?->warn(
                'Skipped David Santos account. Set DAVID_SANTOS_SEED_PASSWORD to seed it.',
            );

            return;
        }

        User::updateOrCreate(
            ['Email' => 'santos.davidaaron06@gmail.com'],
            [
                'First_Name' => 'David',
                'Middle_Name' => null,
                'Surname' => 'Santos',
                'Suffix_Name' => null,
                'User_Address' => 'malabon',
                'Phone_Number' => '09612581001',
                'Password' => $davidPassword,
                'User_Role_ID' => 'super_admin',
                'LGU_ID' => null,
                'Account_Status' => 'Active',
            ],
        );
    }
}
