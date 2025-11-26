<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $users = [
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => 'password123',
                'role' => 'admin',
            ],
            [
                'name' => 'Programmer One',
                'email' => 'programmer1@example.com',
                'password' => 'password123',
                'role' => 'programmer',
            ],
            [
                'name' => 'Programmer Two',
                'email' => 'programmer2@example.com',
                'password' => 'password123',
                'role' => 'programmer',
            ],
            [
                'name' => 'Lecturer One',
                'email' => 'lecturer1@example.com',
                'password' => 'password123',
                'role' => 'lecturer',
            ],
            [
                'name' => 'Lecturer Two',
                'email' => 'lecturer2@example.com',
                'password' => 'password123',
                'role' => 'lecturer',
            ],
            [
                'name' => 'Student One',
                'email' => 'student1@example.com',
                'password' => 'password123',
                'role' => 'student',
            ],
            [
                'name' => 'Student Two',
                'email' => 'student2@example.com',
                'password' => 'password123',
                'role' => 'student',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make($user['password']),
                    'role' => $user['role'],
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
