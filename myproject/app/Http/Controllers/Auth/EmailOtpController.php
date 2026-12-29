<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\EmailOtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class EmailOtpController extends Controller
{
    public function show(Request $request)
    {
        if (! $request->session()->has('email_otp_user_id')) {
            return redirect()->route('login');
        }

        return view('auth.email-otp');
    }

    public function verify(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'regex:/^\d{6}$/'],
        ]);

        $userId = $request->session()->get('email_otp_user_id');
        $user = $userId ? User::with('role')->find($userId) : null;

        if (! $user) {
            $request->session()->forget('email_otp_user_id');
            return redirect()->route('login');
        }

        if (
            ! $user->Email_OTP ||
            ! $user->Email_OTP_Expires_At ||
            $user->Email_OTP_Expires_At->isPast()
        ) {
            $request->session()->forget('email_otp_user_id');
            return redirect()->route('login')
                ->withErrors(['email' => 'Your verification code expired. Please log in again.']);
        }

        if ($user->Email_OTP_Attempts >= 5) {
            $this->clearOtp($user);
            $request->session()->forget('email_otp_user_id');
            return redirect()->route('login')
                ->withErrors(['email' => 'Too many incorrect codes. Please log in again.']);
        }

        if (! Hash::check($data['code'], $user->Email_OTP)) {
            $user->increment('Email_OTP_Attempts');

            return back()->withErrors([
                'code' => 'The verification code is incorrect.',
            ]);
        }

        $this->clearOtp($user);
        $request->session()->forget('email_otp_user_id');

        Auth::login($user);
        $request->session()->regenerate();

        $dashboardRoute = $this->dashboardRoute($user);
        if ($dashboardRoute === null) {
            Auth::logout();
            return redirect()->route('login')
                ->withErrors(['email' => 'Your account does not have a supported role.']);
        }

        return redirect()->route($dashboardRoute);
    }

    public function resend(Request $request)
    {
        $userId = $request->session()->get('email_otp_user_id');
        $user = $userId ? User::find($userId) : null;

        if (! $user) {
            $request->session()->forget('email_otp_user_id');
            return redirect()->route('login');
        }

        $this->sendOtp($user);

        return redirect()->route('login')->with([
            'otp_required' => true,
            'otp_email' => $user->Email,
            'status' => 'A new verification code was sent to your email.',
        ]);
    }

    public function sendOtp(User $user): void
    {
        $code = (string) random_int(100000, 999999);

        $user->update([
            'Email_OTP' => Hash::make($code),
            'Email_OTP_Expires_At' => now()->addMinutes(10),
            'Email_OTP_Attempts' => 0,
        ]);

        Mail::to($user->Email)->send(new EmailOtpMail($code));
    }

    private function clearOtp(User $user): void
    {
        $user->update([
            'Email_OTP' => null,
            'Email_OTP_Expires_At' => null,
            'Email_OTP_Attempts' => 0,
        ]);
    }

    private function dashboardRoute(User $user): ?string
    {
        return match (strtolower(trim($user->role?->Role_Name ?? ''))) {
            'super admin', 'super administrator' => 'superadmin.dashboard',
            'system admin', 'system administrator' => 'systemadmin.dashboard',
            'ldmed chief' => 'chief.dashboard',
            'ldmed employee' => 'employee.dashboard',
            'lgu' => 'lgu.dashboard',
            default => null,
        };
    }
}
