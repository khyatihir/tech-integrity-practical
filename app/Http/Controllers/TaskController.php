<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct()
    {
    }

    public function index(Request $request)
    {
        abort_unless(
            auth()->user()->hasRole('Admin')
            || auth()->user()->can('task.view'),
            403
        );

        $query = Task::with([
            'assignedUser',
            'subtasksRecursive'
        ]);

        if (!auth()->user()->hasRole('Admin')) {
            $query->where('assigned_to', auth()->id());
        }

        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $tasks = $query
            ->whereNull('parent_id')
            ->latest()
            ->paginate(10);

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        abort_unless(auth()->user()->can('task.create'), 403);

        $users = User::all();

        return view('tasks.create', compact('users'));
    }

    public function store(StoreTaskRequest $request)
    {
        abort_unless(auth()->user()->can('task.create'), 403);

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'assigned_to' => $request->assigned_to,
            'created_by' => auth()->id(),
            'parent_id' => $request->parent_id,
            'due_date' => $request->due_date,
        ]);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully');
    }

    public function show(Task $task)
    {
        $this->authorize('view', $task);

        $task->load([
            'assignedUser',
            'subtasksRecursive'
        ]);

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $this->authorize('update', $task);

        $users = User::all();

        return view('tasks.edit', compact('task', 'users'));
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->authorize('update', $task);

        if ($request->user()->can('task.edit')) {
            $task->update([
                'title' => $request->title,
                'description' => $request->description,
                'status' => $request->status,
                'assigned_to' => $request->assigned_to,
                'due_date' => $request->due_date,
            ]);
        } else {
            $task->update([
                'status' => $request->status,
            ]);
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully');
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);

        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully');
    }

    public function storeSubtask(StoreTaskRequest $request, Task $task)
    {
        abort_unless(auth()->user()->can('subtask.create'), 403);

        abort_unless(
            auth()->user()->hasRole('Admin')
            || $task->assigned_to === auth()->id(),
            403
        );

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'assigned_to' => $request->assigned_to,
            'created_by' => auth()->id(),
            'parent_id' => $task->id,
            'due_date' => $request->due_date,
        ]);

        return back()->with('success', 'Subtask created successfully');
    }
}
