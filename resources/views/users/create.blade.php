@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-5">
    Create User
</h1>

<form action="{{ route('users.store') }}" method="POST">

    @csrf

    <div class="mb-3">

        <label>Name</label>

        <input
            type="text"
            name="name"
            class="border p-2 w-full"
        >

    </div>

    <div class="mb-3">

        <label>Email</label>

        <input
            type="email"
            name="email"
            class="border p-2 w-full"
        >

    </div>

    <div class="mb-3">

        <label>Password</label>

        <input
            type="password"
            name="password"
            class="border p-2 w-full"
        >

    </div>

    <div class="mb-5">

        <label>Role</label>

        <select
            name="role"
            class="border p-2 w-full"
        >

            @foreach($roles as $role)

                <option value="{{ $role->name }}">
                    {{ $role->name }}
                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-5">
        <label class="font-semibold block mb-2">Permissions</label>
        <div class="grid gap-3 sm:grid-cols-2">
            @foreach($permissions as $permission)
                <label class="flex items-center gap-2 rounded border border-gray-200 p-3 bg-white">
                    <input
                        type="checkbox"
                        name="permissions[]"
                        value="{{ $permission->name }}"
                        class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                    >
                    <span class="text-sm text-gray-700">{{ str_replace(['.', '_'], [' ', ' '], ucfirst($permission->name)) }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <button
        class="bg-green-500 text-white px-5 py-2 rounded"
    >
        Save User
    </button>

</form>

@endsection