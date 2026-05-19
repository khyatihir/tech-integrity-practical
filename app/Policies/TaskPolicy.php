<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('Admin')
            || $user->can('task.view');
    }

    public function view(User $user, Task $task): bool
    {
        return $user->hasRole('Admin')
            || $task->assigned_to === $user->id;
    }

    public function update(User $user, Task $task): bool
    {
        return $user->can('task.edit')
            || $task->assigned_to === $user->id;
    }

    public function delete(User $user, Task $task): bool
    {
        return $user->can('task.delete');
    }
}
