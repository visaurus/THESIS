<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot password</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; box-sizing: border-box; font-family: system-ui, sans-serif; color: #fff; background: linear-gradient(160deg, #12001f, #470073); }
        main { width: 100%; max-width: 460px; }
        h1 { margin-bottom: 8px; }
        label { display: block; margin: 18px 0 6px; }
        input, button { box-sizing: border-box; width: 100%; padding: 12px; border: 0; border-radius: 8px; font: inherit; }
        button { margin-top: 18px; border-radius: 999px; background: #ffb800; color: #1a002b; font-weight: 700; cursor: pointer; }
        a { color: #fff; }
        .message { margin: 14px 0; }
    </style>
</head>
<body>
<main>
    <h1>Forgot password?</h1>
    <p>Enter your account email. If eligible, we’ll email you the next steps.</p>

    @if (session('status'))
        <p class="message" role="status">{{ session('status') }}</p>
    @endif
    @error('email')
        <p class="message">{{ $message }}</p>
    @enderror

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <label for="email">Account email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
        <button type="submit">Continue</button>
    </form>

    <p><a href="{{ route('login') }}">Back to login</a></p>
</main>
</body>
</html>
