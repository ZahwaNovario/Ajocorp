<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = trim((string) config('admin.email'));
        $password = (string) config('admin.password');
        $name = trim((string) config('admin.name', 'Ajocorp Admin'));
        $username = strtolower(trim((string) config('admin.username')));

        if ($email === '' || $password === '') {
            $this->command?->warn('Skipping AdminUserSeeder: set ADMIN_EMAIL and ADMIN_PASSWORD in .env to seed an admin account.');

            return;
        }

        $attributes = [
            'name' => $name !== '' ? $name : 'Ajocorp Admin',
            'password' => Hash::make($password),
            'role' => User::ROLE_ADMIN,
            'email_verified_at' => now(),
        ];

        if ($username !== '') {
            $attributes['username'] = $username;
        }

        User::query()->updateOrCreate(['email' => $email], $attributes);

        $this->command?->info("Seeded admin account [{$email}].");
    }
}
