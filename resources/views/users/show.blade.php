@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-5">
    User Details
</h1>

<div class="bg-white p-5 rounded shadow">

    <p class="mb-3">
        <strong>Name:</strong>
        {{ $user->name }}
    </p>

    <p class="mb-3">
        <strong>Email:</strong>
        {{ $user->email }}
    </p>

    <p class="mb-3">
        <strong>Role:</strong>

        {{ $user->roles->pluck('name')->implode(', ') }}
    </p>

    <p class="mb-3">
        <strong>Permissions:</strong>

        {{ $user->getAllPermissions()->pluck('name')->implode(', ') ?: 'None assigned' }}
    </p>

</div>

@endsection