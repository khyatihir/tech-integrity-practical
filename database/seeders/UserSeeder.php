<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $userRole = Role::firstWhere('name', 'User');

        $usersData = [
            ['name' => 'Alice Johnson', 'email' => 'alice@example.com'],
            ['name' => 'Bob Miller', 'email' => 'bob@example.com'],
            ['name' => 'Carl Stevens', 'email' => 'carl@example.com'],
            ['name' => 'Dana Parker', 'email' => 'dana@example.com'],
            ['name' => 'Ella Reed', 'email' => 'ella@example.com'],
        ];

        foreach ($usersData as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                ]
            );

            if (! $user->hasRole('User')) {
                $user->assignRole($userRole);
            }
        }
    }
}
