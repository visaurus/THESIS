{{-- resources/views/layouts/lgu_sidebar.blade.php --}}
@section('sidebar-nav')
    @php $active = request()->routeIs('lgu.dashboard'); @endphp
    <a href="{{ route('lgu.dashboard') }}"
       class="block px-4 py-2.5 rounded-lg text-sm transition-colors {{ $active ? 'bg-[#ffc107] text-[#1f0036] font-semibold shadow-sm' : 'text-white/90 hover:bg-white/10' }}">
        Dashboard
    </a>
@endsection

@include('layouts.sidebar_shell', [
    'initials'  => 'L',
    'name'      => 'LGU',
    'roleLabel' => 'LGU',
])