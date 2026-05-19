@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-5">
    Edit Task
</h1>

@if(! auth()->user()->can('task.edit'))
    <div class="mb-5 rounded-lg border border-yellow-300 bg-yellow-50 p-4 text-sm text-yellow-800">
        You can only change the task status.
    </div>
@endif

<form
    action="{{ route('tasks.update', $task) }}"
    method="POST"
>
    @csrf
    @method('PUT')

    @can('task.edit')
        <div class="mb-3">
            <label class="block mb-1">Title</label>
            <input
                type="text"
                name="title"
                value="{{ old('title', $task->title) }}"
                class="border p-2 w-full rounded"
            >
            @error('title')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label class="block mb-1">Description</label>
            <textarea
                name="description"
                class="border p-2 w-full rounded"
                rows="5"
            >{{ old('description', $task->description) }}</textarea>
            @error('description')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>
    @else
        <div class="mb-5 rounded-lg border border-slate-200 bg-slate-50 p-4">
            <p class="text-sm text-slate-700"><strong>Title:</strong> {{ $task->title }}</p>
            <p class="mt-3 text-sm text-slate-700"><strong>Description:</strong> {{ $task->description }}</p>
        </div>
    @endcan

    <div class="mb-3">
        <label class="block mb-1">Status</label>
        <select name="status" class="border p-2 w-full rounded">
            <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
            <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
        </select>
        @error('status')
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
    </div>

    @can('task.edit')
        <div class="mb-3">
            <label class="block mb-1">Assign User</label>
            <select name="assigned_to" class="border p-2 w-full rounded">
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ $task->assigned_to == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
            @error('assigned_to')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5">
            <label class="block mb-1">Due Date</label>
            <input
                type="date"
                name="due_date"
                value="{{ old('due_date', $task->due_date) }}"
                class="border p-2 w-full rounded"
            >
            @error('due_date')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>
    @else
        <div class="mb-5 rounded-lg border border-slate-200 bg-slate-50 p-4">
            <p class="text-sm text-slate-700"><strong>Assigned To:</strong> {{ $task->assignedUser->name }}</p>
        </div>
        <div class="mb-5 rounded-lg border border-slate-200 bg-slate-50 p-4">
            <p class="text-sm text-slate-700"><strong>Due Date:</strong> {{ $task->due_date ? $task->due_date : 'N/A' }}</p>
        </div>
    @endcan

    <button class="bg-blue-500 text-white px-5 py-2 rounded">Update Task</button>
</form>

@endsection