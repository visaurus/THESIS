<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Password reset request</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; box-sizing: border-box; font-family: system-ui, sans-serif; color: #fff; background: linear-gradient(160deg, #12001f, #470073); }
        main { width: 100%; max-width: 560px; }
        label { display: block; margin: 18px 0 6px; }
        input, textarea, button { box-sizing: border-box; width: 100%; padding: 12px; border: 0; border-radius: 8px; font: inherit; }
        textarea { min-height: 140px; resize: vertical; }
        button { margin-top: 18px; border-radius: 999px; background: #ffb800; color: #1a002b; font-weight: 700; cursor: pointer; }
        .message { margin: 14px 0; }
    </style>
</head>
<body>
<main>
    <h1>Password reset request</h1>
    <p>Explain why you need a reset and upload a government ID image or PDF. The file is private and deleted after review. Maximum file size: 5 MB.</p>

    @if ($errors->any())
        <div class="message" role="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.request.submit', ['token' => $token]) }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="email" value="{{ $email }}">
        <input type="hidden" name="token" value="{{ $token }}">

        <label for="reason">Reason for request</label>
        <textarea id="reason" name="reason" maxlength="5000" required>{{ old('reason') }}</textarea>

        <label for="government_id">Government ID (JPG, PNG, WebP, or PDF)</label>
        <input
            id="government_id"
            name="government_id"
            type="file"
            accept=".jpg,.jpeg,.png,.webp,.pdf,image/jpeg,image/png,image/webp,application/pdf"
            required
        >

        <button type="submit">Submit request</button>
    </form>
</main>
</body>
</html>
