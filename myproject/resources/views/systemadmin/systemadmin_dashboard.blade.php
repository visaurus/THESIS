@extends('layouts.default')

@section('sidebar')
    @include('layouts.systemad_sidebar')
@endsection

@section('content')
<div class="min-h-screen bg-[#f3eef8] px-6 py-7">
    <div class="mx-auto max-w-6xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold tracking-tight text-[#4a0d67]">Dashboard</h1>
            <p class="mt-1 text-sm text-gray-500">
                Welcome, System Admin
            </p>
        </div>
    </div>
</div>
@endsection