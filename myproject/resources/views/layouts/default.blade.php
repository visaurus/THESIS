<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <!--@vite('resources/js/app.js')>-->
</head>

<body>
    @yield('side')
    <form class="logout-form" action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="logout-button" type="submit">Log out</button>
    </form>
    <main class="content">
        @yield('content')
    </main>
    <footer></footer>
</body>
</html>