<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\PasswordRecoveryOtpMail;
use App\Mail\PasswordRequestVerificationMail;
use App\Mail\PasswordResetLinkMail;
use App\Models\PasswordRecoveryCode;
use App\Models\PasswordResetRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;
use RuntimeException;

class PasswordRecoveryController extends Controller
{
    private const REQUESTABLE_ROLES = [
        'system_admin',
        'ldmed_employee',
        'ldmed_chief',
        'lgu',
    ];

    public function showRequestForm(): View
    {
        return view('auth.password-request');
    }

    public function start(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $user = $this->userByEmail($data['email']);

        if ($user && $user->Account_Status === 'Active') {
            if ($user->User_Role_ID === 'super_admin') {
                $code = (string) random_int(100000, 999999);

                PasswordRecoveryCode::updateOrCreate(
                    ['user_id' => $user->User_ID],
                    [
                        'code_hash' => Hash::make($code),
                        'expires_at' => now()->addMinutes(10),
                        'attempts' => 0,
                    ],
                );

                $verificationUrl = route('password.otp.show', ['email' => $user->Email]);
                Mail::to($user->Email)->send(new PasswordRecoveryOtpMail($code, $verificationUrl));
            } elseif (
                in_array($user->User_Role_ID, self::REQUESTABLE_ROLES, true)
                && ! PasswordResetRequest::where('user_id', $user->User_ID)
                    ->where('status', 'pending')
                    ->exists()
            ) {
                $this->sendRequestDetailsLink($user);
            }
        }

        return back()->with(
            'status',
            'If the account is eligible, next steps have been sent to its email address.',
        );
    }

    public function showRequestDetails(Request $request, string $token): View|RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        if (! $this->hasValidLink($data['email'], $token, 'request')) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'This request link is invalid or expired.']);
        }

        return view('auth.password-request-details', [
            'email' => $data['email'],
            'token' => $token,
        ]);
    }

    public function submitRequestDetails(Request $request, string $token): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'token' => ['required', 'string', 'size:64'],
            'reason' => ['required', 'string', 'max:5000'],
            'government_id' => [
                'required',
                'file',
                'mimetypes:application/pdf,image/jpeg,image/png,image/webp',
                'max:5120',
            ],
        ]);

        if ($token !== $data['token'] || ! $this->hasValidLink($data['email'], $token, 'request')) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'This request link is invalid or expired.']);
        }

        $user = $this->userByEmail($data['email']);
        if (
            ! $user
            || $user->Account_Status !== 'Active'
            || ! in_array($user->User_Role_ID, self::REQUESTABLE_ROLES, true)
        ) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'This request link is no longer available.']);
        }

        if (
            PasswordResetRequest::where('user_id', $user->User_ID)
                ->where('status', 'pending')
                ->exists()
        ) {
            DB::table('password_recovery_links')->where('email', $user->Email)->delete();

            return redirect()->route('password.request')
                ->with('status', 'A password reset request for this account is already being reviewed.');
        }

        $path = $data['government_id']->store('password-reset-ids', 'local');
        if (! is_string($path) || $path === '') {
            throw new RuntimeException('The uploaded government ID could not be stored.');
        }

        PasswordResetRequest::create([
            'user_id' => $user->User_ID,
            'requester_role_id' => $user->User_Role_ID,
            'reason' => $data['reason'],
            'government_id_path' => $path,
            'status' => 'pending',
        ]);

        DB::table('password_recovery_links')->where('email', $user->Email)->delete();

        return redirect()->route('password.request')
            ->with('status', 'Your password reset request was submitted for administrator review.');
    }

    public function showOtpForm(Request $request): View|RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        return view('auth.password-recovery-otp', ['email' => $data['email']]);
    }

    public function verifyOtpAndReset(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'code' => ['required', 'string', 'regex:/^\d{6}$/'],
            'password' => [
                'required',
                'string',
                'confirmed',
                PasswordRule::min(8)->letters()->mixedCase()->numbers()->symbols(),
            ],
        ]);

        $user = $this->userByEmail($data['email']);
        $recoveryCode = $user
            ? PasswordRecoveryCode::where('user_id', $user->User_ID)->first()
            : null;

        if (
            ! $user
            || $user->User_Role_ID !== 'super_admin'
            || $user->Account_Status !== 'Active'
            || ! $recoveryCode
        ) {
            return back()->withErrors(['code' => 'The recovery code is invalid or expired.']);
        }

        if ($recoveryCode->expires_at->isPast() || $recoveryCode->attempts >= 5) {
            $recoveryCode->delete();

            return back()->withErrors(['code' => 'The recovery code is invalid or expired.']);
        }

        if (! Hash::check($data['code'], $recoveryCode->code_hash)) {
            $recoveryCode->increment('attempts');

            return back()->withErrors(['code' => 'The recovery code is invalid or expired.']);
        }

        $user->update([
            'Password' => $data['password'],
            'Failed_Attempt_Count' => 0,
            'Locked_Until' => null,
        ]);
        $recoveryCode->delete();

        return redirect()->route('login')
            ->with('status', 'Your password was reset. You can now log in.');
    }

    public function showResetForm(Request $request, string $token): View|RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        if (! $this->hasValidLink($data['email'], $token, 'reset')) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'This reset link is invalid or expired.']);
        }

        return view('auth.password-reset', [
            'email' => $data['email'],
            'token' => $token,
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'token' => ['required', 'string', 'size:64'],
            'password' => [
                'required',
                'string',
                'confirmed',
                PasswordRule::min(8)->letters()->mixedCase()->numbers()->symbols(),
            ],
        ]);

        if (! $this->hasValidLink($data['email'], $data['token'], 'reset')) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'This reset link is invalid or expired.']);
        }

        $user = $this->userByEmail($data['email']);
        if (! $user || $user->Account_Status !== 'Active') {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'This reset link is no longer available.']);
        }

        $user->update([
            'Password' => $data['password'],
            'Failed_Attempt_Count' => 0,
            'Locked_Until' => null,
        ]);
        DB::table('password_recovery_links')->where('email', $user->Email)->delete();

        return redirect()->route('login')
            ->with('status', 'Your password was reset. You can now log in.');
    }

    private function sendRequestDetailsLink(User $user): void
    {
        $token = Str::random(64);

        DB::table('password_recovery_links')->updateOrInsert(
            ['email' => $user->Email],
            [
                'token_hash' => Hash::make($token),
                'purpose' => 'request',
                'expires_at' => now()->addMinutes(30),
                'created_at' => now(),
            ],
        );

        $requestUrl = route('password.request.details', [
            'token' => $token,
            'email' => $user->Email,
        ]);

        Mail::to($user->Email)->send(new PasswordRequestVerificationMail($requestUrl));
    }

    private function hasValidLink(string $email, string $token, string $purpose): bool
    {
        $link = DB::table('password_recovery_links')
            ->where('email', $email)
            ->where('purpose', $purpose)
            ->first();

        return $link !== null
            && Carbon::parse($link->expires_at)->isFuture()
            && Hash::check($token, $link->token_hash);
    }

    private function userByEmail(string $email): ?User
    {
        return User::with('role')
            ->whereRaw('LOWER(Email) = ?', [Str::lower($email)])
            ->first();
    }
}
