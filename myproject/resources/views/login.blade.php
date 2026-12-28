<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Login</title>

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
            </style>
    </head>
    <body>
        <main class="login-page">
            <div class="login-card">
                <h1 class="title">BLGF</h1>

                <form action="/login" method="post">
                    @csrf
                    <label for="email">Email Address</label>
                    <br><br>
                    <input type="text" id="email" name="email" placeholder="Type your email">
                    <br><br>
                    <label for="password">Password</label>
                    <br><br>
                    <input type="password" id="password" name="password" placeholder="Type your password">
                    <br><br>
                    <button type="submit">Login</button>

                    @error('email')
                    <p>{{ $message }}</p>
                    @enderror
                </form>
            </div>
        </main>
    </body>
</html>
