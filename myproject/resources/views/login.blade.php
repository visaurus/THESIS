<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Login</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])

            <style>
                body {
                    margin: 0;
                    padding: 0;
                    min-height: 100vh;
                    font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
                    color: #ffffff;
                    background:
                        radial-gradient(circle at 50% 68%, rgba(128, 0, 178, 0.55) 0%, rgba(56, 0, 92, 0.35) 38%, rgba(18, 0, 31, 0.96) 78%),
                        linear-gradient(180deg, #12001f 0%, #24003d 55%, #470073 100%);
                }

                .login-page {
                    min-height: 100vh;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    padding: 40px 20px;
                }

                .title {
                    margin: 18px 0 28px;
                    font-size: 28px;
                    font-weight: 800;
                    letter-spacing: 0.04em;
                    text-align: center;
                    color: #ffffff;
                }
                
                .login-card {
                    width: 100%;
                    max-width: 440px;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                }

                .login-logo {
                    width: 96px;
                    height: 96px;
                    border-radius: 9999px;
                    object-fit: contain;
                    background: rgba(255, 255, 255, 0.95);
                    padding: 4px;
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
                }

                .login-form {
                    width: 100%;
                }

                .login-label {
                    display: block;
                    color: #ffffff;
                    font-size: 14px;
                    margin-bottom: 6px;
                }

                .login-field {
                    margin-bottom: 18px;
                }

                .login-input {
                    width: 100%;
                    box-sizing: border-box;
                    padding: 13px 14px;
                    border-radius: 8px;
                    border: none;
                    font-size: 14px;
                    font-family: Arial, Helvetica, sans-serif;
                    background: #ffffff;
                    color: #111827;
                }

                .login-input:focus {
                    outline: none;
                    box-shadow: 0 0 0 2px #ffb800;
                }

                .login-submit {
                    width: 100%;
                    padding: 12px 24px;
                    border-radius: 9999px;
                    border: none;
                    background: #ffb800;
                    color: #1a002b;
                    font-size: 15px;
                    font-weight: 700;
                    cursor: pointer;
                }

                .login-submit:hover {
                    background: #e5a600;
                }
            </style>
    </head>
    <body>
        <main class="login-page">
            <div class="login-card">
                <img src="{{ asset('images/blgf-logo.png') }}" alt="BLGF Logo" class="login-logo">
                <h1 class="title">BLGF</h1>

                <form action="/login" method="post" class="login-form">
                    @csrf
                    <div class="login-field">
                        <label for="email" class="login-label">
                            Email Address
                        </label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            required
                            class="login-input"
                            placeholder="Type your email"
                        />
                    </div>
                    <div class="login-field">
                        <label for="password" class="login-label">
                            Password
                        </label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            class="login-input"
                            placeholder="Type your password"
                        />
                    </div>
                    <button type="submit" class="login-submit">Login</button>

                    @error('email')
                    <p>{{ $message }}</p>
                    @enderror
                    @if (session('status'))
                    <p role="status">{{ session('status') }}</p>
                    @endif
                    <p style="text-align: center; margin-top: 16px;">
                        <a href="{{ route('password.request') }}" style="color: #ffffff;">Forgot password?</a>
                    </p>
                </form>
            </div>
        </main>
        @include('auth.otp-modal')
    </body>
</html>