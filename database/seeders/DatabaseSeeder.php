<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin. Password hanya diisi saat akun pertama kali dibuat,
        // jadi menjalankan seeder lagi tidak mengembalikan password ke "password".
        $admin = User::firstOrCreate(
            ['email' => 'admin@astacala.test'],
            ['name' => 'Admin Astacala', 'password' => Hash::make('password')]
        );
        $admin->forceFill(['is_admin' => true])->save();

        // Akun pemain contoh (bukan admin) untuk mencoba aplikasi mobile
        User::firstOrCreate(
            ['email' => 'pemain@astacala.test'],
            ['name' => 'Pemain Demo', 'password' => Hash::make('password')]
        );

        $this->call([
            CardSeeder::class,
            MissionSeeder::class,
            ClueCardSeeder::class,
            SpecialCardSeeder::class,
            GameSessionSeeder::class,
        ]);
    }
}
