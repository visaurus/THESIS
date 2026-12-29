<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Super Admin password recovery</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; box-sizing: border-box; font-family: system-ui, sans-serif; color: #fff; background: linear-gradient(160deg, #12001f, #470073); }
        main { width: 100%; max-width: 460px; }
        label { display: block; margin: 18px 0 6px; }
        input, button { box-sizing: border-box; width: 100%; padding: 12px; border: 0; border-radius: 8px; font: inherit; }
        button { margin-top: 18px; border-radius: 999px; background: #ffb800; color: #1a002b; font-weight: 700; cursor: pointer; }
        .message { margin: 14px 0; }
    </style>
</head>
<body>
<main>
    <h1>Super Admin password recovery</h1>
    <p>Enter the one-time code sent to your email and choose a new password.</p>

    @if ($errors->any())
        <div class="message" role="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.otp.verify') }}">
        @csrf
        <input type="hidden" name="email" value="{{ $email }}">

        <label for="code">Email code</label>
        <input id="code" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required>

        <label for="password">New password</label>
        <input id="password" name="password" type="password" autocomplete="new-password" required>

        <label for="password_confirmation">Confirm new password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>

        <button type="submit">Reset password</button>
    </form>
</main>
</body>
</html>
