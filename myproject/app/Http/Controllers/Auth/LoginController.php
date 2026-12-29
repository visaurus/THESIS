<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::with('role')
            ->where('Email', $credentials['email'])
            ->first();

        if (! $user || ! Hash::check($credentials['password'], $user->Password)) {
            return back()
                ->withErrors(['email' => 'Invalid email or password.'])
                ->onlyInput('email');
        }

        if ($user->Account_Status !== 'Active' || $user->Locked_Until?->isFuture()) {
            return back()
                ->withErrors(['email' => 'Your account is not active. Please contact an administrator.'])
                ->onlyInput('email');
        }

        $dashboardRoute = match (strtolower(trim($user->role?->Role_Name ?? ''))) {
            'super admin', 'super administrator' => 'superadmin.dashboard',
            'system admin', 'system administrator' => 'systemadmin.dashboard',
            'ldmed chief' => 'chief.dashboard',
            'ldmed employee' => 'employee.dashboard',
            'lgu' => 'lgu.dashboard',
            default => null,
        };

        if ($dashboardRoute === null) {
            return back()
                ->withErrors(['email' => 'Your account does not have a supported role.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        if (! config('auth.email_otp_enabled')) {
            Auth::login($user);

            return redirect()->route($dashboardRoute);
        }

        $request->session()->put('email_otp_user_id', $user->User_ID);

        app(EmailOtpController::class)->sendOtp($user);

        return redirect()->route('login')->with([
            'otp_required' => true,
            'otp_email' => $user->Email,
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->forget('email_otp_user_id');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}