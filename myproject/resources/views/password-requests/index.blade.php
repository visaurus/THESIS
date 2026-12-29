@extends('layouts.default')

@section('sidebar')
    @if ($isSuperAdmin)
        @include('layouts.superad_sidebar')
    @else
        @include('layouts.systemad_sidebar')
    @endif
@endsection

@section('content')
    <div class="mx-auto max-w-6xl p-6">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Password reset requests</h1>

        @if (session('status'))
            <p class="mb-4 rounded-lg bg-green-100 p-3 text-green-900" role="status">{{ session('status') }}</p>
        @endif

        @if ($requests->isEmpty())
            <p class="rounded-lg bg-white p-6 text-gray-700">There are no password reset requests.</p>
        @else
            <div class="space-y-5">
                @foreach ($requests as $passwordRequest)
                    <article class="rounded-xl bg-white p-6 shadow">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900">
                                    {{ $passwordRequest->user->First_Name }} {{ $passwordRequest->user->Surname }}
                                </h2>
                                <p class="text-sm text-gray-600">{{ $passwordRequest->user->Email }}</p>
                                <p class="text-sm text-gray-600">
                                    {{ $passwordRequest->user->role?->Role_Name ?? 'Unknown role' }}
                                </p>
                            </div>
                            <span class="rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-800">
                                {{ ucfirst($passwordRequest->status) }}
                            </span>
                        </div>

                        <p class="mt-4 whitespace-pre-line text-gray-800">{{ $passwordRequest->reason }}</p>
                        <p class="mt-2 text-sm text-gray-500">
                            Submitted {{ $passwordRequest->created_at->format('M d, Y H:i') }}
                        </p>

                        @if ($passwordRequest->status === 'pending')
                            <div class="mt-5 flex flex-wrap gap-3">
                                <a
                                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-800 hover:bg-gray-50"
                                    href="{{ route(($isSuperAdmin ? 'superadmin' : 'systemadmin').'.password-requests.id', $passwordRequest->id) }}"
                                >
                                    Download government ID
                                </a>
                                <form method="POST" action="{{ route(($isSuperAdmin ? 'superadmin' : 'systemadmin').'.password-requests.approve', $passwordRequest->id) }}">
                                    @csrf
                                    <button class="rounded-lg bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800" type="submit">
                                        Approve
                                    </button>
                                </form>
                                <form method="POST" action="{{ route(($isSuperAdmin ? 'superadmin' : 'systemadmin').'.password-requests.reject', $passwordRequest->id) }}">
                                    @csrf
                                    <button class="rounded-lg bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800" type="submit">
                                        Reject
                                    </button>
                                </form>
                            </div>
                        @elseif ($passwordRequest->reviewer)
                            <p class="mt-3 text-sm text-gray-500">
                                Reviewed by {{ $passwordRequest->reviewer->First_Name }} {{ $passwordRequest->reviewer->Surname }}
                                @if ($passwordRequest->reviewed_at)
                                    on {{ $passwordRequest->reviewed_at->format('M d, Y H:i') }}
                                @endif
                            </p>
                        @endif
                    </article>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $requests->links() }}
            </div>
        @endif
    </div>
@endsection
