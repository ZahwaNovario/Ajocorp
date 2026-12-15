<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('member')->after('email');
        });

        $now = now();

        $users = [
            [
                'name' => 'Ajocorp Admin',
                'email' => 'admin@ajocorp.local',
                'password' => Hash::make('Aj0c0rp!Adm1n#2026$Sec'),
                'role' => 'admin',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Ajocorp Editor',
                'email' => 'editor@ajocorp.local',
                'password' => Hash::make('Aj0c0rp!Ed1t0r#2026$Sec'),
                'role' => 'editor',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($users as $user) {
            $exists = DB::table('users')->where('email', $user['email'])->exists();

            if ($exists) {
                DB::table('users')
                    ->where('email', $user['email'])
                    ->update([
                        'name' => $user['name'],
                        'password' => $user['password'],
                        'role' => $user['role'],
                        'updated_at' => $now,
                    ]);
            } else {
                DB::table('users')->insert($user);
            }
        }
    }

    public function down(): void
    {
        DB::table('users')
            ->whereIn('email', ['admin@ajocorp.local', 'editor@ajocorp.local'])
            ->delete();

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};