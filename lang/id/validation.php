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
    'exists' => ':attribute yang dipilih tidak ditemukan.',
    'boolean' => ':attribute harus bernilai benar atau salah.',
    'array'  => ':attribute harus berupa daftar.',
    'date'   => ':attribute harus berupa tanggal yang valid.',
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
        // misi
        'pos'          => 'Pos',
        'title'        => 'Judul misi',
        'category'     => 'Kategori',
        'ar_type'      => 'Interaksi AR',
        'objective'    => 'Cara menyelesaikan',
        'reward'       => 'Hadiah',
        'gives_clue'   => 'Clue',
        'card_id'      => 'Kartu terkait',
        'is_active'    => 'Status aktif',
        'clue_number'  => 'Urutan clue',
        'clue_card_id' => 'Clue Card',
        // sesi & hasil misi
        'team_name'       => 'Nama regu',
        'players'         => 'Pemain',
        'players.*.name'  => 'Nama pemain',
        'players.*.role'  => 'Peran pemain',
        'status'          => 'Status',
        'ending'          => 'Ending',
        'current_pos'     => 'Pos terakhir',
        'stamina'         => 'Stamina',
        'clues_collected' => 'Jumlah clue',
        'started_at'      => 'Waktu mulai',
        'finished_at'     => 'Waktu selesai',
        'notes'           => 'Catatan',
        'mission_id'      => 'Misi',
        'score'           => 'Skor',
        'stamina_change'  => 'Perubahan stamina',
        'clue_found'      => 'Clue ditemukan',
        'device_name'     => 'Nama perangkat',
    ],
];
