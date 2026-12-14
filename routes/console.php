<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Jadikan user sebagai admin:   php artisan user:admin email@contoh.com
// Cabut status admin:           php artisan user:admin email@contoh.com --remove
Artisan::command('user:admin {email} {--remove : Cabut status admin}', function (string $email) {
    $user = \App\Models\User::where('email', $email)->first();

    if (! $user) {
        $this->error("User dengan email {$email} tidak ditemukan.");

        return 1;
    }

    $user->forceFill(['is_admin' => ! $this->option('remove')])->save();
    $this->info($user->is_admin ? "{$user->name} sekarang ADMIN." : "{$user->name} sekarang PEMAIN biasa.");

    return 0;
})->purpose('Jadikan user sebagai admin (atau cabut dengan --remove)');
