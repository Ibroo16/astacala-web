<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin untuk percobaan login
        User::updateOrCreate(
            ['email' => 'admin@astacala.test'],
            ['name' => 'Admin Astacala', 'password' => Hash::make('password')]
        );

        $this->call(CardSeeder::class);
    }
}
