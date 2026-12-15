<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@ajocorp.local'],
            [
                'name' => 'Ajocorp Admin',
                'password' => 'password',
                'role' => User::ROLE_ADMIN,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'editor@ajocorp.local'],
            [
                'name' => 'Ajocorp Editor',
                'password' => 'password',
                'role' => User::ROLE_EDITOR,
            ]
        );

        $this->call([
            SiteSettingSeeder::class,
            ServiceSeeder::class,
            ProjectSeeder::class,
            TeamMemberSeeder::class,
        ]);
    }
}