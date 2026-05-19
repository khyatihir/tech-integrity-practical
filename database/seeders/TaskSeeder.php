<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $assignedUsers = User::role('User')->take(2)->get();

        if (! $admin || $assignedUsers->count() < 2) {
            return;
        }

        $tasks = [
            [
                'title' => 'Plan sprint backlog',
                'description' => 'Define the next sprint work items and confirm resources.',
                'status' => 'pending',
                'assigned_to' => $assignedUsers[0]->id,
                'due_date' => now()->addDays(5)->toDateString(),
            ],
            [
                'title' => 'Review client requirements',
                'description' => 'Validate requirement details with the client and update task scope.',
                'status' => 'in_progress',
                'assigned_to' => $assignedUsers[1]->id,
                'due_date' => now()->addDays(3)->toDateString(),
            ],
            [
                'title' => 'Prepare status report',
                'description' => 'Generate the weekly progress report for stakeholders.',
                'status' => 'pending',
                'assigned_to' => $assignedUsers[0]->id,
                'due_date' => now()->addDays(7)->toDateString(),
            ],
            [
                'title' => 'Set up development environment',
                'description' => 'Install required tools and configure the local project setup.',
                'status' => 'completed',
                'assigned_to' => $assignedUsers[1]->id,
                'due_date' => now()->subDay()->toDateString(),
            ],
            [
                'title' => 'Write task documentation',
                'description' => 'Document workflows and task creation rules for the project.',
                'status' => 'in_progress',
                'assigned_to' => $assignedUsers[0]->id,
                'due_date' => now()->addDays(4)->toDateString(),
            ],
        ];

        foreach ($tasks as $taskData) {
            Task::updateOrCreate(
                ['title' => $taskData['title']],
                array_merge($taskData, [
                    'description' => $taskData['description'],
                    'created_by' => $admin->id,
                    'parent_id' => null,
                ])
            );
        }
    }
}
