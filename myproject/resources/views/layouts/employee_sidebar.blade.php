{{-- resources/views/layouts/employee_sidebar.blade.php --}}
@section('sidebar-nav')
    @php $active = request()->routeIs('employee.dashboard'); @endphp
    <a href="{{ route('employee.dashboard') }}"
       class="block px-4 py-2.5 rounded-lg text-sm transition-colors {{ $active ? 'bg-[#ffc107] text-[#1f0036] font-semibold shadow-sm' : 'text-white/90 hover:bg-white/10' }}">
        Dashboard
    </a>
    <a href="{{ route('profile') }}"
       class="block px-4 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs('profile') ? 'bg-[#ffc107] text-[#1f0036] font-semibold shadow-sm' : 'text-white/90 hover:bg-white/10' }}">
        My Profile
    </a>
@endsection

@include('layouts.sidebar_shell', [
    'initials'  => 'E',
    'name'      => 'Employee',
    'roleLabel' => 'Employee',
])