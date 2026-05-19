@extends('layouts.app')

@section('content')

<div class="flex justify-between mb-5">

    <h1 class="text-2xl font-bold">
        Users
    </h1>

    <a
        href="{{ route('users.create') }}"
        class="bg-green-500 text-white px-4 py-2 rounded"
    >
        Create User
    </a>

</div>

<table class="w-full border">

    <thead>

        <tr>
            <th class="border p-2">Name</th>
            <th class="border p-2">Email</th>
            <th class="border p-2">Role</th>
            <th class="border p-2">Permissions</th>
            <th class="border p-2">Actions</th>
        </tr>

    </thead>

    <tbody>

        @foreach($users as $user)

            <tr>

                <td class="border p-2">
                    {{ $user->name }}
                </td>

                <td class="border p-2">
                    {{ $user->email }}
                </td>

                <td class="border p-2">
                    {{ $user->roles->pluck('name')->implode(', ') }}
                </td>

                <td class="border p-2 text-sm text-gray-600">
                    {{ $user->getAllPermissions()->pluck('name')->implode(', ') ?: 'Standard' }}
                </td>

                <td class="border p-2 flex gap-2">

                    <a
                        href="{{ route('users.show', $user) }}"
                        class="bg-blue-500 text-white px-2 py-1 rounded"
                    >
                        View
                    </a>

                    <a
                        href="{{ route('users.edit', $user) }}"
                        class="bg-yellow-500 text-white px-2 py-1 rounded"
                    >
                        Edit
                    </a>

                    <form
                        action="{{ route('users.destroy', $user) }}"
                        method="POST"
                    >

                        @csrf
                        @method('DELETE')

                        <button
                            class="bg-red-500 text-white px-2 py-1 rounded"
                        >
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

        @endforeach

    </tbody>

</table>

<div class="mt-5">
    {{ $users->links() }}
</div>

@endsection