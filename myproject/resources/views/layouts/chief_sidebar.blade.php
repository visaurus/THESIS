{{-- resources/views/layouts/chief_sidebar.blade.php --}}
@section('sidebar-nav')
    @php $active = request()->routeIs('chief.dashboard'); @endphp
    <a href="{{ route('chief.dashboard') }}"
       class="block px-4 py-2.5 rounded-lg text-sm transition-colors {{ $active ? 'bg-[#ffc107] text-[#1f0036] font-semibold shadow-sm' : 'text-white/90 hover:bg-white/10' }}">
        Dashboard
    </a>

    <a href="{{ route('chief.records-manage') }}"
       class="block px-4 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs('chief.records-manage') ? 'bg-[#ffc107] text-[#1f0036] font-semibold shadow-sm' : 'text-white/90 hover:bg-white/10' }}">
        Records Management
    </a>

    <a href="{{ route('chief.chief-reports') }}"
       class="block px-4 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs('chief.chief-reports') ? 'bg-[#ffc107] text-[#1f0036] font-semibold shadow-sm' : 'text-white/90 hover:bg-white/10' }}">
        Reports
    </a>

    <a href="{{ route('profile') }}"
       class="block px-4 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs('profile') ? 'bg-[#ffc107] text-[#1f0036] font-semibold shadow-sm' : 'text-white/90 hover:bg-white/10' }}">
        My Profile
    </a>
@endsection

@include('layouts.sidebar_shell', [
    'initials'  => 'C',
    'name'      => 'Chief',
    'roleLabel' => 'Chief',
])