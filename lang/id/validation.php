<?php

// Pesan validasi Bahasa Indonesia (hanya aturan yang dipakai di aplikasi ini;
// aturan lain otomatis memakai bahasa Inggris bawaan Laravel).
return [
    'required'  => ':attribute wajib diisi.',
    'email'     => ':attribute harus berupa alamat email yang valid.',
    'unique'    => ':attribute sudah terdaftar.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'string'    => ':attribute harus berupa teks.',
    'integer'   => ':attribute harus berupa angka bulat.',
    'between'   => [
        'numeric' => ':attribute harus di antara :min dan :max.',
        'string'  => ':attribute harus di antara :min dan :max karakter.',
    ],
    'max' => [
        'string'  => ':attribute maksimal :max karakter.',
        'file'    => ':attribute maksimal :max kilobyte.',
        'numeric' => ':attribute maksimal :max.',
    ],
    'min' => [
        'string' => ':attribute minimal :min karakter.',
    ],
    'image'  => ':attribute harus berupa gambar.',
    'mimes'  => ':attribute harus berformat: :values.',
    'in'     => ':attribute yang dipilih tidak valid.',
    'uploaded' => ':attribute gagal diunggah (mungkin terlalu besar).',

    'password' => [
        'min' => ':attribute minimal :min karakter.',
    ],

    'attributes' => [
        'name'         => 'Nama',
        'email'        => 'Email',
        'password'     => 'Password',
        'type'         => 'Jenis kartu',
        'rarity'       => 'Rarity',
        'description'  => 'Penjelasan',
        'ability'      => 'Special ability',
        'effect'       => 'Efek',
        'stamina_cost' => 'Biaya stamina',
        'image'        => 'Gambar',
    ],
];
