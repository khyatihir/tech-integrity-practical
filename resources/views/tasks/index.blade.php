@extends('layouts.app')

@section('content')

<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-3xl font-bold">Tasks</h1>
            <p class="mt-1 text-sm text-gray-500">Manage your active tasks, view subtasks, and assign work clearly.</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <form method="GET" class="flex flex-wrap gap-2">
                <input
                    type="text"
                    name="search"
                    placeholder="Search"
                    value="{{ request('search') }}"
                    class="border rounded-lg px-3 py-2"
                >

                <select name="status" class="border rounded-lg px-3 py-2">
                    <option value="">All</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                </select>

                <button class="bg-indigo-600 text-white rounded-lg px-4 py-2 hover:bg-indigo-700">Filter</button>
            </form>

            @can('task.create')
                <a href="{{ route('tasks.create') }}" class="inline-flex items-center rounded-lg bg-emerald-600 px-4 py-2 text-white hover:bg-emerald-700">
                    Create Task
                </a>
            @endcan
        </div>
    </div>

    <div class="grid gap-5">
        @forelse($tasks as $task)
            <article class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition hover:shadow-lg">
                <div class="md:flex md:items-start md:justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900">{{ $task->title }}</h2>
                        <p class="mt-2 text-sm text-gray-600">{{ \Illuminate\Support\Str::limit($task->description, 120) }}</p>
                        <div class="mt-4 flex flex-wrap gap-2 text-sm">
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-slate-700">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-slate-700">Assigned to: {{ $task->assignedUser->name }}</span>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-slate-700">Subtasks: {{ $task->subtasksRecursive->count() }}</span>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('tasks.show', $task) }}" class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">View</a>
                        @can('update', $task)
                            <a href="{{ route('tasks.edit', $task) }}" class="rounded-lg bg-yellow-500 px-4 py-2 text-white hover:bg-yellow-600">Edit</a>
                        @endcan
                        @can('delete', $task)
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button class="rounded-lg bg-red-500 px-4 py-2 text-white hover:bg-red-600">Delete</button>
                            </form>
                        @endcan
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-gray-300 bg-gray-50 p-8 text-center text-gray-600">
                No tasks found yet. Create a new task to get started.
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $tasks->links() }}
    </div>
</div>

@endsection
