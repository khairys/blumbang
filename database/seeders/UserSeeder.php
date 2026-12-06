<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Development seed only: set ADMIN_SEED_PASSWORD in .env, otherwise a random password is generated.
        $password = env('ADMIN_SEED_PASSWORD') ?: Str::password(16);
        if (! env('ADMIN_SEED_PASSWORD')) {
            $this->command?->warn("Generated admin password for admin@blumbang.desa.id: {$password}");
        }

        User::firstOrCreate(
            ['email' => 'admin@blumbang.desa.id'],
            [
                'name'     => 'Administrator',
                'password' => Hash::make($password),
            ]
        );
    }
}
