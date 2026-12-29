<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserRole;
use App\Mail\EmailOtpMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RoleAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_requires_email_otp_before_redirecting_to_each_role_dashboard(): void
    {
        Mail::fake();
        config(['auth.email_otp_enabled' => true]);
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);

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

            $response = $this->post(route('login.submit'), [
                'email' => "{$roleId}@example.com",
                'password' => 'test-password',
            ]);

            $response
                ->assertRedirect(route('login'))
                ->assertSessionHas('email_otp_user_id')
                ->assertSessionHas('otp_required', true)
                ->assertSessionHas('otp_email', "{$roleId}@example.com");

            $this->withoutVite()
                ->get(route('login'))
                ->assertOk()
                ->assertSee('id="otpModal"', false)
                ->assertSee('action="'.route('email-otp.verify').'"', false)
                ->assertSee('name="code"', false);

            $this->assertGuest();

            $code = null;
            Mail::assertSent(EmailOtpMail::class, function (EmailOtpMail $mail) use (&$code): bool {
                $code = $mail->code;
                return true;
            });

            $this->post(route('email-otp.verify'), [
                'code' => $code,
            ])->assertRedirect(route($dashboardRoute));

            $this->assertAuthenticatedAs(User::where('Email', "{$roleId}@example.com")->firstOrFail());

            $this->post(route('logout'))->assertRedirect(route('login'));
        }
    }

    public function test_login_can_skip_email_otp_when_disabled(): void
    {
        Mail::fake();
        config(['auth.email_otp_enabled' => false]);

        UserRole::create([
            'User_Role_ID' => 'ldmed_employee',
            'Role_Name' => 'LDMED Employee',
        ]);
        $user = User::factory()->create([
            'Email' => 'employee@example.com',
            'Password' => 'test-password',
            'User_Role_ID' => 'ldmed_employee',
        ]);

        $this->post(route('login.submit'), [
            'email' => 'employee@example.com',
            'password' => 'test-password',
        ])->assertRedirect(route('employee.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('users', [
            'User_ID' => $user->User_ID,
            'Email_OTP' => null,
        ]);
        Mail::assertNothingSent();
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

    public function test_chief_profile_displays_the_chief_sidebar(): void
    {
        $this->withoutVite();

        UserRole::create([
            'User_Role_ID' => 'ldmed_chief',
            'Role_Name' => 'LDMED Chief',
        ]);
        $chief = User::factory()->create([
            'User_Role_ID' => 'ldmed_chief',
        ]);

        $this->actingAs($chief)
            ->get(route('profile'))
            ->assertOk()
            ->assertSee('Records Management')
            ->assertSee('Chief');
    }

    public function test_employee_records_management_displays_the_employee_sidebar(): void
    {
        $this->withoutVite();

        UserRole::create([
            'User_Role_ID' => 'ldmed_employee',
            'Role_Name' => 'LDMED Employee',
        ]);
        $employee = User::factory()->create([
            'User_Role_ID' => 'ldmed_employee',
        ]);

        $this->actingAs($employee)
            ->get(route('employee.employee-records-manage'))
            ->assertOk()
            ->assertSee('Records Management')
            ->assertSee(route('employee.dashboard'))
            ->assertDontSee(route('chief.dashboard'));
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
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
