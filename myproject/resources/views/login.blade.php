<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Login</title>

            <style>
                body {
                    text-align: center;
                    color: black;
                }
            </style>
    </head>
    <body>
        <h1>BLGF</h1>

        <form action="/login" method="post">
            @csrf
            <label for="email">Email:</label>
            <input type="text" id="email" name="email" placeholder="Type your email">
            <br><br>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Type your password">
            <br><br>
            <button type="submit">Login</button>

            @error('email')
            <p>{{ $message }}</p>
            @enderror
        </form>
    </body>
</html>
