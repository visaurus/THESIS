<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Email verification</title>
</head>
<body>
    <main>
        <h1>Enter verification code</h1>
        <p>We sent a 6-digit code to your email.</p>

        @if (session('status'))
            <p>{{ session('status') }}</p>
        @endif

        <form action="{{ route('email-otp.verify') }}" method="POST">
            @csrf
            <label for="code">Verification code</label>
            <input id="code" name="code" type="text" inputmode="numeric" maxlength="6" pattern="\d{6}" required autocomplete="one-time-code">
            @error('code')
                <p>{{ $message }}</p>
            @enderror
            <button type="submit">Verify and log in</button>
        </form>

        <form action="{{ route('email-otp.resend') }}" method="POST">
            @csrf
            <button type="submit">Send a new code</button>
        </form>
    </main>
</body>
</html>
