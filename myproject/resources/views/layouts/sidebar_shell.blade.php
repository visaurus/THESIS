{{-- resources/views/layouts/sidebar_shell.blade.php --}}
<aside class="app-sidebar">
    <div class="app-sidebar-header">
        <div class="app-sidebar-avatar">
            {{ $initials ?? 'U' }}
        </div>
        <p class="font-semibold text-sm text-center">{{ $name ?? '' }}</p>
        <p class="text-xs text-white/70">{{ $roleLabel ?? '' }}</p>
    </div>

    <nav class="app-sidebar-nav">
        @yield('sidebar-nav')
    </nav>

    <div class="app-sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="app-sidebar-logout">
                Logout
            </button>
        </form>
    </div>
</aside>