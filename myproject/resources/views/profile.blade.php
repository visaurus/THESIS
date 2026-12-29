@extends('layouts.default')

@section('sidebar')
    @php
        $rawRole = auth()->user()->role;
        $roleString = is_object($rawRole)
            ? ($rawRole->User_Role_ID ?? $rawRole->slug ?? $rawRole->name ?? '')
            : (string) $rawRole;
        $role = strtolower(str_replace([' ', '-'], '_', trim($roleString)));
    @endphp

    @if (in_array($role, ['systemadmin', 'system_admin'], true))
        @include('layouts.systemad_sidebar')
    @elseif (in_array($role, ['superadmin', 'super_admin'], true))
        @include('layouts.superad_sidebar')
    @elseif (in_array($role, ['chief', 'ldmed_chief'], true))
        @include('layouts.chief_sidebar')
    @elseif ($role === 'lgu')
        @include('layouts.lgu_sidebar')
    @else
        @include('layouts.employee_sidebar')
    @endif
@endsection

@section('content')
@php
    $user = auth()->user();

    $roleKey = is_object($user->role)
        ? ($user->role->User_Role_ID ?? $user->role->slug ?? $user->role->name ?? '')
        : (string) $user->role;

    $normalizedRole = strtolower(str_replace([' ', '-'], '_', $roleKey));

    $roleLabels = [
        'systemadmin'  => 'System Admin',
        'system_admin' => 'System Admin',
        'superadmin'   => 'Super Admin',
        'super_admin'  => 'Super Admin',
        'chief'        => 'Chief',
        'ldmed_chief'  => 'Chief',
        'lgu'          => 'LGU',
        'employee'     => 'Employee',
    ];

    $roleDisplay = $roleLabels[$normalizedRole]
        ?? (is_object($user->role) ? ($user->role->name ?? $roleKey) : ucfirst($roleKey));

    $statusDisplay = ucfirst((string) ($user->status ?? 'Active'));
    $fullName = collect([
        $user->First_Name,
        $user->Middle_Name,
        $user->Surname,
        $user->Suffix_Name,
    ])->filter()->implode(' ');
@endphp

<div class="min-h-screen bg-[#f3eef8] px-6 py-7">
    <div class="mx-auto max-w-6xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold tracking-tight text-[#4a0d67]">My Profile</h1>
            <p class="mt-1 text-sm text-gray-500">
                View your account details and manage password change requests.
            </p>
        </div>

        {{-- Account Information Card --}}
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-purple-100">
            <h2 class="text-xs font-bold uppercase tracking-wider text-[#4a0d67]">
                Account Information
            </h2>

            <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="rounded-xl border border-gray-200 bg-white px-5 py-4">
                    <div class="text-xs font-medium text-gray-400">Full name</div>
                    <div class="mt-1 text-sm font-semibold text-gray-900">
                        {{ $fullName }}
                    </div>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white px-5 py-4">
                    <div class="text-xs font-medium text-gray-400">Email address</div>
                    <div class="mt-1 text-sm font-semibold text-gray-900">
                        {{ $user->Email }}
                    </div>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white px-5 py-4">
                    <div class="text-xs font-medium text-gray-400">Role</div>
                    <div class="mt-1 text-sm font-semibold text-gray-900">
                        {{ $roleDisplay }}
                    </div>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white px-5 py-4">
                    <div class="text-xs font-medium text-gray-400">Account status</div>
                    <div class="mt-1 text-sm font-semibold text-gray-900">
                        {{ $statusDisplay }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection