<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="app-shell">
@php
    $user = auth()->user();
    $role = strtolower((string) data_get($user, 'role', ''));

    $sidebars = [
        'superadmin'          => 'layouts.superad_sidebar',
        'super admin'         => 'layouts.superad_sidebar',
        'super administrator' => 'layouts.superad_sidebar',
        'systemadmin'         => 'layouts.systemad_sidebar',
        'chief'               => 'layouts.chief_sidebar',
        'employee'            => 'layouts.employee_sidebar',
        'lgu'                 => 'layouts.lgu_sidebar',
    ];

    $sidebar = $sidebars[$role] ?? null;
@endphp

    <div class="flex min-h-screen">
        @hasSection('sidebar')
            @yield('sidebar')
        @elseif ($sidebar)
            @include($sidebar)
        @endif

        <main class="app-main">
            {{ $slot ?? '' }}
            @yield('content')
        </main>
    </div>

    
</body>
</html>