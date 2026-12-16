@php
    // Daftar halaman & aksi untuk command palette (Ctrl+K). Kartu & misi diambil dari API.
    $user = auth()->user();
    $pages = [
        ['title' => 'Beranda', 'url' => route('home'), 'keywords' => 'home depan utama'],
        ['title' => 'Galeri Kartu', 'url' => route('cards.index'), 'keywords' => 'kartu semua card'],
        ['title' => 'Peta Jalur', 'url' => route('map'), 'keywords' => 'map pos papan jalur'],
        ['title' => 'Cara Bermain', 'url' => route('guide'), 'keywords' => 'aturan panduan rules tutorial'],
        ['title' => 'Tentang', 'url' => route('about'), 'keywords' => 'about tim astacala'],
        ['title' => 'Dokumentasi API', 'url' => route('api.docs'), 'hint' => 'Swagger / OpenAPI', 'keywords' => 'swagger openapi rest endpoint developer'],
        ['title' => 'Status Server (API health)', 'url' => url('/api/health'), 'hint' => 'GET /api/health', 'keywords' => 'health status uptime monitoring'],
    ];
    foreach (\App\Models\Card::TYPES as $type => $label) {
        $pages[] = ['title' => 'Galeri: ' . $label, 'url' => route('cards.index', ['type' => $type]), 'keywords' => $type . ' kartu'];
    }
    if ($user) {
        $pages[] = ['title' => $user->is_admin ? 'Panel Admin' : 'Dashboard', 'url' => route('dashboard'), 'keywords' => 'dashboard panel grafik statistik'];
        $pages[] = ['title' => 'Sesi Permainan', 'url' => route('panel.sessions'), 'keywords' => 'riwayat sesi hasil'];
        $pages[] = ['title' => 'Profil Saya', 'url' => route('profile'), 'keywords' => 'profil badge gelar statistik'];
        if ($user->is_admin) {
            $pages[] = ['title' => 'Kelola Misi', 'url' => route('panel.missions'), 'keywords' => 'admin misi crud'];
            $pages[] = ['title' => 'Kelola Kartu', 'url' => route('panel.cards'), 'keywords' => 'admin kartu crud'];
            $pages[] = ['title' => 'Tambah Misi', 'url' => route('panel.missions.create'), 'keywords' => 'baru buat misi'];
            $pages[] = ['title' => 'Log Aktivitas', 'url' => route('panel.activity'), 'keywords' => 'audit riwayat perubahan siapa'];
            $pages[] = ['title' => 'Tambah Kartu', 'url' => route('panel.cards.create'), 'keywords' => 'baru buat kartu upload'];
        }
    } else {
        $pages[] = ['title' => 'Masuk', 'url' => route('login'), 'keywords' => 'login'];
        $pages[] = ['title' => 'Daftar Akun', 'url' => route('register'), 'keywords' => 'register buat akun'];
    }
    $actions = [];
    if (is_file(public_path(config('jejak.guide_pdf')))) {
        $actions[] = ['title' => 'Unduh Buku Panduan (PDF)', 'url' => asset(config('jejak.guide_pdf')), 'download' => true, 'keywords' => 'pdf rulebook download'];
    }
    if ($user) {
        $actions[] = ['title' => 'Keluar', 'run' => 'logout', 'hint' => $user->email, 'keywords' => 'logout sign out'];
    }
    $paletteData = [
        'api' => url('/api'),
        'cardUrl' => route('cards.show', ['card' => '__ID__']),
        'mapUrl' => route('map'),
        'pages' => $pages,
        'actions' => $actions,
    ];
@endphp
<script type="application/json" id="palette-data">@json($paletteData)</script>
