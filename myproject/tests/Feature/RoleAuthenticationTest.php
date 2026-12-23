<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_redirects_each_role_to_its_dashboard(): void
    {
        $roles = [
            ['super_admin', 'Super Admin', 'superadmin.dashboard'],
            ['system_admin', 'System Admin', 'systemadmin.dashboard'],
            ['ldmed_chief', 'LDMED Chief', 'chief.dashboard'],
            ['ldmed_employee', 'LDMED Employee', 'employee.dashboard'],
            ['lgu', 'LGU', 'lgu.dashboard'],
        ];

        foreach ($roles as [$roleId, $roleName, $dashboardRoute]) {
            UserRole::create([
                'User_Role_ID' => $roleId,
                'Role_Name' => $roleName,
            ]);

            User::factory()->create([
                'Email' => "{$roleId}@example.com",
                'Password' => 'test-password',
                'User_Role_ID' => $roleId,
            ]);

            $this->post(route('login.submit'), [
                'email' => "{$roleId}@example.com",
                'password' => 'test-password',
            ])->assertRedirect(route($dashboardRoute));
        }
    }

    public function test_users_cannot_access_another_roles_dashboard(): void
    {
        $this->withoutVite();

        UserRole::create([
            'User_Role_ID' => 'system_admin',
            'Role_Name' => 'System Admin',
        ]);
        UserRole::create([
            'User_Role_ID' => 'super_admin',
            'Role_Name' => 'Super Admin',
        ]);

        $systemAdmin = User::factory()->create([
            'User_Role_ID' => 'system_admin',
        ]);
        $superAdmin = User::factory()->create([
            'User_Role_ID' => 'super_admin',
        ]);

        $this->actingAs($systemAdmin)
            ->get(route('superadmin.dashboard'))
            ->assertForbidden();

        $this->actingAs($superAdmin)
            ->get(route('superadmin.dashboard'))
            ->assertOk();
    }

    public function test_inactive_accounts_cannot_log_in(): void
    {
        UserRole::create([
            'User_Role_ID' => 'ldmed_employee',
            'Role_Name' => 'LDMED Employee',
        ]);

        User::factory()->create([
            'Email' => 'inactive@example.com',
            'Password' => 'test-password',
            'User_Role_ID' => 'ldmed_employee',
            'Account_Status' => 'Inactive',
        ]);

        $this->post(route('login.submit'), [
            'email' => 'inactive@example.com',
            'password' => 'test-password',
        ])
            ->assertSessionHasErrors('email')
            ->assertGuest();
    }
}
