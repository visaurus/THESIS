<?php

namespace Tests\Feature;

use App\Mail\PasswordRecoveryOtpMail;
use App\Mail\PasswordRequestVerificationMail;
use App\Mail\PasswordResetLinkMail;
use App\Models\PasswordRecoveryCode;
use App\Models\PasswordResetRequest;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PasswordRecoveryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(ThrottleRequests::class);
    }

    public function test_super_admin_can_reset_password_with_a_one_time_email_code(): void
    {
        Mail::fake();
        $superAdmin = $this->createAccount('super_admin', 'Super Admin', 'superadmin@example.com');

        $this->post(route('password.email'), ['email' => $superAdmin->Email])
            ->assertRedirect()
            ->assertSessionHas('status');

        $recoveryCode = PasswordRecoveryCode::where('user_id', $superAdmin->User_ID)->firstOrFail();
        $code = null;
        $verificationUrl = null;

        Mail::assertSent(PasswordRecoveryOtpMail::class, function (PasswordRecoveryOtpMail $mail) use (&$code, &$verificationUrl): bool {
            $code = $mail->code;
            $verificationUrl = $mail->verificationUrl;

            return true;
        });

        $this->assertTrue(Hash::check($code, $recoveryCode->code_hash));
        $this->get($verificationUrl)->assertOk();

        $this->post(route('password.otp.verify'), [
            'email' => $superAdmin->Email,
            'code' => $code,
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('NewPassword123!', $superAdmin->fresh()->Password));
        $this->assertDatabaseMissing('password_recovery_codes', ['user_id' => $superAdmin->User_ID]);
    }

    public function test_regular_users_and_system_admins_get_email_links_to_submit_requests(): void
    {
        Mail::fake();
        Storage::fake('local');
        $employee = $this->createAccount('ldmed_employee', 'LDMED Employee', 'employee@example.com');
        $systemAdmin = $this->createAccount('system_admin', 'System Admin', 'systemadmin@example.com');
        $chief = $this->createAccount('ldmed_chief', 'LDMED Chief', 'chief@example.com');
        $lgu = $this->createAccount('lgu', 'LGU', 'lgu@example.com');

        $employeeRequest = $this->submitRequest($employee);
        $systemAdminRequest = $this->submitRequest($systemAdmin, usePdf: true);
        $chiefRequest = $this->submitRequest($chief);
        $lguRequest = $this->submitRequest($lgu);

        $this->assertSame('pending', $employeeRequest->status);
        $this->assertSame('pending', $systemAdminRequest->status);
        $this->assertSame('pending', $chiefRequest->status);
        $this->assertSame('pending', $lguRequest->status);
        Storage::disk('local')->assertExists($employeeRequest->government_id_path);
        Storage::disk('local')->assertExists($systemAdminRequest->government_id_path);

        $reviewingSystemAdmin = $this->createAccount('system_admin', 'System Admin', 'reviewer@example.com');
        $superAdmin = $this->createAccount('super_admin', 'Super Admin', 'superadmin@example.com');

        $this->withoutVite()
            ->actingAs($reviewingSystemAdmin)
            ->get(route('systemadmin.password-requests.index'))
            ->assertOk()
            ->assertSee($employee->Email)
            ->assertSee($chief->Email)
            ->assertSee($lgu->Email)
            ->assertDontSee($systemAdmin->Email);

        $this->actingAs($reviewingSystemAdmin)
            ->get(route('systemadmin.password-requests.id', $systemAdminRequest->id))
            ->assertNotFound();

        $this->actingAs($superAdmin)
            ->get(route('superadmin.password-requests.index'))
            ->assertOk()
            ->assertSee($employee->Email)
            ->assertSee($chief->Email)
            ->assertSee($lgu->Email)
            ->assertSee($systemAdmin->Email);

        $this->actingAs($superAdmin)
            ->get(route('superadmin.password-requests.id', $systemAdminRequest->id))
            ->assertOk();
    }

    public function test_approval_sends_one_time_reset_link_and_deletes_the_id_after_review(): void
    {
        Mail::fake();
        Storage::fake('local');
        $employee = $this->createAccount('ldmed_employee', 'LDMED Employee', 'employee@example.com');
        $superAdmin = $this->createAccount('super_admin', 'Super Admin', 'superadmin@example.com');
        $passwordRequest = $this->submitRequest($employee);
        $idPath = $passwordRequest->government_id_path;

        $this->actingAs($superAdmin)
            ->post(route('superadmin.password-requests.approve', $passwordRequest->id))
            ->assertRedirect(route('superadmin.password-requests.index'))
            ->assertSessionHas('status');

        $this->assertSame('approved', $passwordRequest->fresh()->status);
        $this->assertNull($passwordRequest->fresh()->government_id_path);
        $this->assertSame($superAdmin->User_ID, $passwordRequest->fresh()->reviewed_by);
        Storage::disk('local')->assertMissing($idPath);

        $resetUrl = null;
        Mail::assertSent(PasswordResetLinkMail::class, function (PasswordResetLinkMail $mail) use (&$resetUrl): bool {
            $resetUrl = $mail->resetUrl;

            return true;
        });
        $this->get($resetUrl)->assertOk();

        $parts = parse_url($resetUrl);
        $token = basename($parts['path']);

        $this->post(route('password.update'), [
            'email' => $employee->Email,
            'token' => $token,
            'password' => 'UpdatedPassword123!',
            'password_confirmation' => 'UpdatedPassword123!',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('UpdatedPassword123!', $employee->fresh()->Password));
        $this->assertDatabaseMissing('password_recovery_links', ['email' => $employee->Email]);
    }

    public function test_request_upload_rejects_non_image_and_non_pdf_files(): void
    {
        Mail::fake();
        Storage::fake('local');
        $employee = $this->createAccount('ldmed_employee', 'LDMED Employee', 'employee@example.com');
        $this->post(route('password.email'), ['email' => $employee->Email]);

        $requestUrl = null;
        Mail::assertSent(PasswordRequestVerificationMail::class, function (PasswordRequestVerificationMail $mail) use (&$requestUrl): bool {
            $requestUrl = $mail->requestUrl;

            return true;
        });

        $parts = parse_url($requestUrl);
        $token = basename($parts['path']);

        $this->post(route('password.request.submit', ['token' => $token]), [
            'email' => $employee->Email,
            'token' => $token,
            'reason' => 'I cannot access my account.',
            'government_id' => UploadedFile::fake()->create('malicious.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors('government_id');

        $this->assertDatabaseCount('password_reset_requests', 0);
    }

    public function test_deleting_a_requesting_account_also_deletes_its_pending_id_file(): void
    {
        Mail::fake();
        Storage::fake('local');
        $employee = $this->createAccount('ldmed_employee', 'LDMED Employee', 'employee@example.com');
        $superAdmin = $this->createAccount('super_admin', 'Super Admin', 'superadmin@example.com');
        $passwordRequest = $this->submitRequest($employee);
        $idPath = $passwordRequest->government_id_path;

        $this->actingAs($superAdmin)
            ->delete(route('superadmin.accounts.destroy', $employee->User_ID))
            ->assertRedirect(route('superadmin.accounts.index'));

        Storage::disk('local')->assertMissing($idPath);
        $this->assertDatabaseMissing('password_reset_requests', ['id' => $passwordRequest->id]);
    }

    private function createAccount(string $roleId, string $roleName, string $email): User
    {
        UserRole::firstOrCreate(
            ['User_Role_ID' => $roleId],
            ['Role_Name' => $roleName],
        );

        return User::factory()->create([
            'Email' => $email,
            'User_Role_ID' => $roleId,
        ]);
    }

    private function submitRequest(User $user, bool $usePdf = false): PasswordResetRequest
    {
        $this->post(route('password.email'), ['email' => $user->Email])
            ->assertRedirect()
            ->assertSessionHas('status');

        $requestUrl = null;
        Mail::assertSent(PasswordRequestVerificationMail::class, function (PasswordRequestVerificationMail $mail) use (&$requestUrl, $user): bool {
            if (str_contains($mail->requestUrl, urlencode($user->Email))) {
                $requestUrl = $mail->requestUrl;
            }

            return $requestUrl !== null;
        });

        $parts = parse_url($requestUrl);
        $token = basename($parts['path']);

        $this->get($requestUrl)->assertOk();
        $this->post(route('password.request.submit', ['token' => $token]), [
            'email' => $user->Email,
            'token' => $token,
            'reason' => 'I need access to my account again.',
            'government_id' => $usePdf
                ? UploadedFile::fake()->create('government-id.pdf', 10, 'application/pdf')
                : UploadedFile::fake()->create('government-id.png', 10, 'image/png'),
        ])->assertRedirect(route('password.request'));

        return PasswordResetRequest::where('user_id', $user->User_ID)->firstOrFail();
    }
}
