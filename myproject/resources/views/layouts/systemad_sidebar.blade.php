{{-- resources/views/layouts/system_sidebar.blade.php --}}
@section('sidebar-nav')
    <a href="{{ route('systemadmin.dashboard') }}"
       class="block px-4 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs('systemadmin.dashboard') ? 'bg-[#ffc107] text-[#1f0036] font-semibold shadow-sm' : 'text-white/90 hover:bg-white/10' }}">
        Dashboard
    </a>
    <a href="{{ route('systemadmin.accounts.index') }}"
       class="block px-4 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs('systemadmin.accounts.*') ? 'bg-[#ffc107] text-[#1f0036] font-semibold shadow-sm' : 'text-white/90 hover:bg-white/10' }}">
        Manage Accounts
    </a>
    <a href="{{ route('systemadmin.password-requests.index') }}"
       class="block px-4 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs('systemadmin.password-requests.*') ? 'bg-[#ffc107] text-[#1f0036] font-semibold shadow-sm' : 'text-white/90 hover:bg-white/10' }}">
        Password Requests
    </a>
    <a href="{{ route('profile') }}"
       class="block px-4 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs('profile') ? 'bg-[#ffc107] text-[#1f0036] font-semibold shadow-sm' : 'text-white/90 hover:bg-white/10' }}">
        My Profile
    </a>
@endsection

@include('layouts.sidebar_shell', [
    'initials'  => 'SA',
    'name'      => 'System Administrator',
    'roleLabel' => 'System Administrator',
])