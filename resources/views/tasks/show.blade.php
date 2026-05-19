@extends('layouts.app')

@section('content')

<div class="space-y-6">
    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-3xl font-bold">{{ $task->title }}</h1>
            <p class="text-sm text-gray-500">Task details and subtask management for this work item.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('tasks.index') }}" class="rounded-lg bg-slate-200 px-4 py-2 text-slate-700 hover:bg-slate-300">Back to Tasks</a>
            @can('update', $task)
                <a href="{{ route('tasks.edit', $task) }}" class="rounded-lg bg-yellow-500 px-4 py-2 text-white hover:bg-yellow-600">
                    {{ auth()->user()->can('task.edit') ? 'Edit Task' : 'Update Status' }}
                </a>
            @endcan
        </div>
    </div>

    <div class="grid gap-5 lg:grid-cols-3">
        <div class="lg:col-span-2 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="space-y-4">
                <div>
                    <h2 class="text-xl font-semibold">Description</h2>
                    <p class="mt-2 text-gray-700">{{ $task->description }}</p>
                </div>

                <div class="grid gap-3 md:grid-cols-2">
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <span class="text-sm text-gray-500">Status</span>
                        <p class="mt-2 font-semibold text-gray-900">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <span class="text-sm text-gray-500">Assigned To</span>
                        <p class="mt-2 font-semibold text-gray-900">{{ $task->assignedUser->name }}</p>
                    </div>
                </div>

                <div class="grid gap-3 md:grid-cols-2">
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <span class="text-sm text-gray-500">Created By</span>
                        <p class="mt-2 font-semibold text-gray-900">{{ $task->creator?->name ?? 'Unknown' }}</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <span class="text-sm text-gray-500">Due Date</span>
                        <p class="mt-2 font-semibold text-gray-900">{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('d M Y') : 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-semibold mb-4">Quick Actions</h2>
            <div class="space-y-3">
                @can('subtask.create')
                    <button onclick="document.getElementById('subtask-form').classList.toggle('hidden')" class="w-full rounded-lg bg-emerald-600 px-4 py-3 text-white hover:bg-emerald-700">Add Subtask</button>
                @endcan
                <div class="rounded-2xl bg-slate-50 p-4">
                    <p class="text-sm text-gray-500">Subtasks</p>
                    <p class="mt-2 text-2xl font-semibold text-gray-900">{{ $task->subtasksRecursive->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    @can('subtask.create')
        <div id="subtask-form" class="hidden rounded-2xl border border-gray-200 bg-gray-50 p-6 shadow-sm">
            <h2 class="text-xl font-semibold mb-4">Create Subtask</h2>
            <form action="{{ route('tasks.subtasks.store', $task) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700">Title</label>
                    <input type="text" name="title" class="mt-2 w-full rounded-lg border-gray-300 shadow-sm" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" rows="3" class="mt-2 w-full rounded-lg border-gray-300 shadow-sm"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <select name="status" class="mt-2 w-full rounded-lg border-gray-300 shadow-sm">
                        <option value="pending">Pending</option>
                        <option value="in_progress">In Progress</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                <input type="hidden" name="assigned_to" value="{{ auth()->id() }}">
                <button class="rounded-lg bg-green-600 px-5 py-3 text-white hover:bg-green-700">Save Subtask</button>
            </form>
        </div>
    @endcan

    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold">Subtask Tree</h2>
                <p class="text-sm text-gray-500">Nested subtasks for this task, shown recursively.</p>
            </div>
            <span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700">{{ $task->subtasksRecursive->count() }} items</span>
        </div>

        @if($task->subtasksRecursive->count())
            <ul class="mt-6 space-y-3">
                @foreach($task->subtasksRecursive as $subtask)
                    @include('tasks.subtask-item', ['subtask' => $subtask])
                @endforeach
            </ul>
        @else
            <div class="mt-6 rounded-2xl bg-slate-50 p-6 text-center text-gray-600">
                No subtasks yet. Use the button above to create one.
            </div>
        @endif
    </div>
</div>

@endsection