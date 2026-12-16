<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\ApiResponse;
use App\Http\Controllers\Controller;

/** GET /api — info API dan daftar endpoint */
class InfoController extends Controller
{
    use ApiResponse;

    public function __invoke()
    {
        $base = url('/api');

        return $this->ok([
            'name'          => 'REST API Jejak di Atas Langit',
            'status'        => 'online',
            'base_url'      => $base,
            'auth'          => 'Bearer token dari POST /api/login (Laravel Sanctum)',
            'documentation' => url('/api/docs'),
            'openapi'       => asset('docs/openapi.yaml'),
            'endpoints'     => [
                ['method' => 'POST',         'path' => '/api/register',               'akses' => 'publik',         'keterangan' => 'Daftar akun pemain, dapat token'],
                ['method' => 'POST',         'path' => '/api/login',                  'akses' => 'publik',         'keterangan' => 'Login, dapat token'],
                ['method' => 'GET',          'path' => '/api/me',                     'akses' => 'token',          'keterangan' => 'Data akun yang login'],
                ['method' => 'POST',         'path' => '/api/logout',                 'akses' => 'token',          'keterangan' => 'Hapus token'],
                ['method' => 'GET',          'path' => '/api/dashboard',              'akses' => 'token',          'keterangan' => 'Ringkasan + data grafik (?days=14)'],
                ['method' => 'GET',          'path' => '/api/profile',                'akses' => 'token',          'keterangan' => 'Profil, statistik & badge pemain'],
                ['method' => 'GET',          'path' => '/api/users/{id}/profile',     'akses' => 'admin',          'keterangan' => 'Profil pemain lain'],
                ['method' => 'GET',          'path' => '/api/options',                'akses' => 'publik',         'keterangan' => 'Pilihan dropdown (jenis kartu, kategori, peran, ...)'],
                ['method' => 'GET',          'path' => '/api/missions',               'akses' => 'publik',         'keterangan' => 'Daftar misi (?category=&q=&active=1)'],
                ['method' => 'GET',          'path' => '/api/missions/{id}',          'akses' => 'publik',         'keterangan' => 'Detail misi'],
                ['method' => 'POST',         'path' => '/api/missions',               'akses' => 'admin',          'keterangan' => 'Tambah misi'],
                ['method' => 'PUT|PATCH',    'path' => '/api/missions/{id}',          'akses' => 'admin',          'keterangan' => 'Ubah misi'],
                ['method' => 'DELETE',       'path' => '/api/missions/{id}',          'akses' => 'admin',          'keterangan' => 'Hapus misi'],
                ['method' => 'GET',          'path' => '/api/cards',                  'akses' => 'publik',         'keterangan' => 'Daftar kartu (?type=character|item|place|action|special|clue&q=)'],
                ['method' => 'GET',          'path' => '/api/cards/{id}',             'akses' => 'publik',         'keterangan' => 'Detail kartu'],
                ['method' => 'GET',          'path' => '/api/card-types',             'akses' => 'publik',         'keterangan' => 'Jenis kartu + jumlahnya'],
                ['method' => 'POST',         'path' => '/api/cards',                  'akses' => 'admin',          'keterangan' => 'Tambah kartu (bisa upload gambar)'],
                ['method' => 'PUT|PATCH',    'path' => '/api/cards/{id}',             'akses' => 'admin',          'keterangan' => 'Ubah kartu'],
                ['method' => 'DELETE',       'path' => '/api/cards/{id}',             'akses' => 'admin',          'keterangan' => 'Hapus kartu'],
                ['method' => 'GET',          'path' => '/api/sessions',               'akses' => 'token',          'keterangan' => 'Riwayat sesi (admin: semua, pemain: miliknya)'],
                ['method' => 'POST',         'path' => '/api/sessions',               'akses' => 'token',          'keterangan' => 'Mulai sesi (mobile)'],
                ['method' => 'GET',          'path' => '/api/sessions/{id}',          'akses' => 'pemilik/admin',  'keterangan' => 'Detail sesi + hasil misi'],
                ['method' => 'PUT|PATCH',    'path' => '/api/sessions/{id}',          'akses' => 'pemilik/admin',  'keterangan' => 'Perbarui status sesi (mobile)'],
                ['method' => 'DELETE',       'path' => '/api/sessions/{id}',          'akses' => 'admin',          'keterangan' => 'Hapus sesi'],
                ['method' => 'POST',         'path' => '/api/sessions/{id}/results',  'akses' => 'pemilik/admin',  'keterangan' => 'Simpan hasil misi'],
                ['method' => 'DELETE',       'path' => '/api/results/{id}',           'akses' => 'admin',          'keterangan' => 'Hapus hasil misi'],
            ],
        ], 'API online.');
    }
}
