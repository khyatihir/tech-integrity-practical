@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-5">Create Task</h1>

<form action="{{ route('tasks.store') }}" method="POST">

    @csrf

    <div class="mb-3">
        <label>Title</label>

        <input
            type="text"
            name="title"
            class="border p-2 w-full"
        >
    </div>

    <div class="mb-3">
        <label>Description</label>

        <textarea
            name="description"
            class="border p-2 w-full"
        ></textarea>
    </div>

    <div class="mb-3">
        <label>Status</label>

        <select name="status" class="border p-2 w-full">
            <option value="pending">Pending</option>
            <option value="in_progress">In Progress</option>
            <option value="completed">Completed</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Assign User</label>

        <select name="assigned_to" class="border p-2 w-full">
            @foreach($users as $user)
                <option value="{{ $user->id }}">
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="bg-green-500 text-white px-4 py-2 rounded">
        Save Task
    </button>

</form>

@endsection
