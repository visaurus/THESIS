{{-- resources/views/layouts/system_sidebar.blade.php --}}
@section('sidebar-nav')
    @php $active = request()->routeIs('systemadmin.dashboard'); @endphp
    <a href="{{ route('systemadmin.dashboard') }}"
       class="block px-4 py-2.5 rounded-lg text-sm transition-colors {{ $active ? 'bg-[#ffc107] text-[#1f0036] font-semibold shadow-sm' : 'text-white/90 hover:bg-white/10' }}">
        Dashboard
    </a>
    <a href="{{ route('systemadmin.accounts.index') }}"
       class="block px-4 py-2.5 rounded-lg text-sm transition-colors {{ $active ? 'bg-[#ffc107] text-[#1f0036] font-semibold shadow-sm' : 'text-white/90 hover:bg-white/10' }}">
        Manage Accounts
    </a>
@endsection

@include('layouts.sidebar_shell', [
    'initials'  => 'SA',
    'name'      => 'System Administrator',
    'roleLabel' => 'System Administrator',
])