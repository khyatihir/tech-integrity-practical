<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'task.view',
            'task.create',
            'task.edit',
            'task.delete',
            'subtask.create',
            'user.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission
            ]);
        }

        $adminRole = Role::firstOrCreate([
            'name' => 'Admin'
        ]);

        $userRole = Role::firstOrCreate([
            'name' => 'User'
        ]);

        $adminRole->givePermissionTo($permissions);

        $userRole->givePermissionTo([
            'task.view',
            'subtask.create',
        ]);

        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password')
            ]
        );

        $admin->assignRole('Admin');
    }
}
