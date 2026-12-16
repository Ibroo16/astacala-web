@extends('layouts.app')

@section('title', 'Cara Bermain')
@section('description', 'Cara bermain boardgame Jejak di Atas Langit: tujuan, persiapan, jalannya giliran, peran regu, dan aplikasi AR. Unduh buku panduan PDF dan APK Android.')

@section('content')
<div class="container guide">
    <section class="guide-hero panel">
        <div class="guide-hero__text">
            <p class="eyebrow">Buku Panduan Singkat</p>
            <h1>Cara Bermain</h1>
            <p class="lead">Satu regu pendaki naik bersama dari perkemahan ke Puncak Abadi. Hadapi rintangan, selesaikan misi di setiap Pos, dan ungkap misteri pendaki yang hilang.</p>
            <div class="facts-row">
                <div><strong>3–4</strong><span>pemain</span></div>
                <div><strong>10+</strong><span>tahun</span></div>
                <div><strong>45–60</strong><span>menit</span></div>
            </div>
        </div>

        <div class="downloads">
            <div class="dl">
                <div class="dl__icon dl__icon--pdf" aria-hidden="true">
                    <svg viewBox="0 0 48 48"><path d="M12 4h17l9 9v31H12z"/><path d="M29 4v9h9"/><path d="M18 25h14M18 31h14M18 37h9"/></svg>
                </div>
                <div class="dl__body">
                    <strong>Buku Panduan (PDF)</strong>
                    <span class="muted small">Aturan lengkap, daftar kartu & misi{{ $pdf && $pdf['size'] ? ' · ' . $pdf['size'] : '' }}</span>
                </div>
                @if ($pdf)
                    <a href="{{ $pdf['url'] }}" class="btn btn--gold" download data-no-loader>Unduh</a>
                @else
                    <span class="btn btn--ghost is-disabled">Segera</span>
                @endif
            </div>
            <div class="dl">
                <div class="dl__icon dl__icon--apk" aria-hidden="true">
                    <svg viewBox="0 0 48 48"><rect x="13" y="4" width="22" height="40" rx="4"/><path d="M21 38h6"/><path d="M24 12v14m-6-6 6 6 6-6"/></svg>
                </div>
                <div class="dl__body">
                    <strong>Aplikasi AR (Android)</strong>
                    <span class="muted small">Pindai kartu & kirim hasil misi ke web{{ $apk && $apk['size'] ? ' · ' . $apk['size'] : '' }}</span>
                </div>
                @if ($apk)
                    <a href="{{ $apk['url'] }}" class="btn btn--gold" download data-no-loader>Unduh APK</a>
                @else
                    <span class="btn btn--ghost is-disabled" title="APK belum diunggah ke server">Segera</span>
                @endif
            </div>
            <p class="muted small dl__note">Pasang APK: buka file di HP Android, izinkan "Instal aplikasi tidak dikenal", lalu masuk dengan akun dari web ini.</p>
        </div>
    </section>

    <nav class="guide-toc" aria-label="Isi halaman">
        <a href="#tujuan">Tujuan</a><a href="#persiapan">Persiapan</a><a href="#giliran">Giliran</a>
        <a href="#pos">Pos & Stamina</a><a href="#peran">Peran</a><a href="#kartu">Kartu</a><a href="#aplikasi">Aplikasi AR</a>
    </nav>

    <section id="tujuan" class="section">
        <h2 class="section__title">Tujuan &amp; Tiga Akhir Cerita</h2>
        <div class="endings">
            <div class="ending ending--good"><h3>True / Good Ending</h3><p>Regu sampai di Puncak Abadi sambil memegang <strong>3 Clue Card</strong>. Pindai papan di puncak untuk melihat kebenaran tentang pendaki yang hilang.</p></div>
            <div class="ending ending--neutral"><h3>Neutral Ending</h3><p>Regu sampai di puncak, tetapi Clue Card <strong>kurang dari 3</strong>. Pendakian berhasil, sebagian cerita tetap misteri.</p></div>
            <div class="ending ending--bad"><h3>Bad Ending</h3><p><strong>Stamina regu habis</strong> sebelum puncak, atau gagal dua kali di misi Puncak Abadi. Regu harus turun gunung.</p></div>
        </div>
    </section>

    <section id="persiapan" class="section">
        <h2 class="section__title">Persiapan</h2>
        <ol class="steps steps--guide steps--3">
            <li><span class="steps__num">1</span><div><strong>Buka papan</strong><p>Taruh pion regu di gerbang Perkemahan.</p></div></li>
            <li><span class="steps__num">2</span><div><strong>Kocok dek</strong><p>Pisahkan Item, Place, Action, dan Special Card, letakkan tertutup.</p></div></li>
            <li><span class="steps__num">3</span><div><strong>Susun Mission Card</strong><p>Tumpukan Main Path dan Side Path diurutkan Pos 1–5. Clue Card dikocok di dekatnya.</p></div></li>
            <li><span class="steps__num">4</span><div><strong>Pilih karakter &amp; peran</strong><p>Jabran, Jackson, atau Jonathan, plus satu peran per pemain.</p></div></li>
            <li><span class="steps__num">5</span><div><strong>Atur stamina</strong><p>Stamina regu mulai dari 12 dan tidak boleh melebihi angka awal.</p></div></li>
            <li><span class="steps__num">6</span><div><strong>Nyalakan aplikasi</strong><p>Masuk, tekan Mulai Sesi, lalu pindai papan untuk adegan pembuka.</p></div></li>
        </ol>
    </section>

    <section id="giliran" class="section">
        <h2 class="section__title">Jalannya Giliran</h2>
        <div class="turn">
            <div class="turn__step"><span>1</span><h3>Gulir &amp; pindah</h3><p>Lempar dadu, majukan pion. Pion <strong>selalu berhenti di Pos</strong>.</p></div>
            <div class="turn__step"><span>2</span><h3>Aksi kartu</h3><p>Boleh main 1 Action Card: lakukan tantangannya, bayar 1 stamina.</p></div>
            <div class="turn__step"><span>3</span><h3>Eksplorasi AR</h3><p>Jalankan efek petak dan pindai kartu yang baru diambil.</p></div>
            <div class="turn__step"><span>4</span><h3>Keputusan cabang</h3><p>Di Pos: pilih Main Path atau Side Path, lalu selesaikan misinya.</p></div>
        </div>
        <p class="center"><a href="{{ route('map') }}" class="btn btn--ghost">Lihat Peta Jalur &amp; arti petak &rarr;</a></p>
    </section>

    <section id="pos" class="section">
        <h2 class="section__title">Pos &amp; Stamina</h2>
        <div class="grid-2">
            <div class="panel">
                <h3>Di setiap Pos</h3>
                <p><strong>Main Path</strong> lebih berat, tetapi hanya jalur ini yang memberi Clue Card. <strong>Side Path</strong> lebih ringan dan memulihkan tenaga, tanpa petunjuk.</p>
                <p class="muted">Pathfinder memutuskan jalurnya. Raka Pratama atau aplikasi menilai berhasil atau gagal.</p>
            </div>
            <div class="panel">
                <h3>Stamina regu</h3>
                <p>Berkurang saat memainkan Action Card, gagal misi, atau terkena cuaca. Pulih lewat Item Card, tempat istirahat, dan misi Side Path.</p>
                <p class="muted">Stamina 0 berarti Bad Ending.</p>
            </div>
        </div>
    </section>

    <section id="peran" class="section">
        <h2 class="section__title">Peran Regu</h2>
        <div class="roles">
            <div class="role-card role-card--green"><h3>Pathfinder</h3><p>Memutuskan cabang di setiap Pos dan boleh mengintip kedua Mission Card.</p></div>
            <div class="role-card role-card--red"><h3>Quartermaster</h3><p>Mengurus Item Card regu dan boleh memberikannya ke pemain lain kapan saja.</p></div>
            <div class="role-card role-card--gold"><h3>Chronicler</h3><p>Sekali per permainan boleh mengulang satu misi Main Path yang gagal.</p></div>
            <div class="role-card role-card--blue"><h3>Raka Pratama</h3><p>Porter (NPC): membacakan cerita, menjaga waktu, dan menilai misi.</p></div>
        </div>
    </section>

    <section id="kartu" class="section">
        <h2 class="section__title">Jenis Kartu</h2>
        <div class="types">
            @foreach (['character' => 'Pemandu dengan kemampuan khusus.', 'item' => 'Perlengkapan yang disimpan dan dipakai.', 'place' => 'Tempat yang disinggahi beserta efeknya.', 'action' => 'Tantangan fisik, biaya 1 stamina.', 'special' => 'Kejutan di petak peringatan.', 'clue' => 'Petunjuk misteri, kumpulkan 3.'] as $type => $text)
                <a class="type-box type-box--{{ $type }}" href="{{ route('cards.index', ['type' => $type]) }}">
                    <h3>{{ $type === 'clue' ? 'Clue' : ucfirst($type) }}</h3>
                    <p>{{ $text }}</p>
                </a>
            @endforeach
        </div>
    </section>

    <section id="aplikasi" class="section">
        <h2 class="section__title">Memakai Aplikasi AR</h2>
        <ol class="steps steps--guide">
            <li><span class="steps__num">1</span><div><strong>Pasang &amp; masuk</strong><p>Unduh APK di atas, lalu masuk dengan akun dari web ini.</p></div></li>
            <li><span class="steps__num">2</span><div><strong>Mulai sesi</strong><p>Aplikasi mencatat regu, stamina, dan posisi selama permainan.</p></div></li>
            <li><span class="steps__num">3</span><div><strong>Pindai kartu</strong><p>Arahkan kamera ke kartu atau papan sampai adegan AR muncul.</p></div></li>
            <li><span class="steps__num">4</span><div><strong>Lihat hasilnya di web</strong><p>Hasil misi, badge, dan riwayat sesi muncul di Dashboard dan Profil Saya.</p></div></li>
        </ol>
    </section>
</div>
@endsection
