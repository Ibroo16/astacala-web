@extends('layouts.app')

@section('title', 'Peta Jalur')
@section('description', 'Peta jalur interaktif boardgame Jejak di Atas Langit: klik setiap Pos untuk melihat misinya, dari gerbang perkemahan sampai kawah Puncak Abadi.')

@section('content')
<div class="container" data-map-page data-api="{{ url('/api/missions') }}?active=1&per_page=50">
    <div class="page-head">
        <div>
            <p class="eyebrow">Peta Interaktif</p>
            <h1>Peta Jalur Pendakian</h1>
            <p class="muted">Klik titik Pos di papan untuk melihat misinya. Regu berangkat dari gerbang perkemahan dan berakhir di kawah Puncak Abadi.</p>
        </div>
        <a href="{{ route('guide') }}" class="btn btn--ghost">Cara Bermain &rarr;</a>
    </div>

    <div class="map-layout">
        <div class="panel panel--flush map-board">
            <div data-map><span class="sk sk--block" style="aspect-ratio:1400/1008"></span></div>
        </div>

        <aside class="panel map-info" data-map-info aria-live="polite">
            <p class="muted">Pilih salah satu Pos di peta.</p>
        </aside>
    </div>

    <div class="panel">
        <h2 class="panel__sub">Arti Petak di Papan</h2>
        <div class="tile-legend">
            <div><i class="tl tl--yellow"></i><strong>Kompas kuning</strong><span>Jalan biasa, tidak ada efek.</span></div>
            <div><i class="tl tl--green"></i><strong>Kompas hijau</strong><span>Ambil 1 Item Card.</span></div>
            <div><i class="tl tl--blue"></i><strong>Kompas biru</strong><span>Ambil 1 Place Card, jalankan efeknya.</span></div>
            <div><i class="tl tl--red"></i><strong>Kompas merah</strong><span>Ambil 1 Action Card ke tangan.</span></div>
            <div><i class="tl tl--warn">!</i><strong>Tanda peringatan</strong><span>Ambil 1 Special Card, langsung jalankan.</span></div>
            <div><i class="tl tl--star">✦</i><strong>Pos (bintang)</strong><span>Berhenti! Ambil Mission Card.</span></div>
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('js/trailmap.js') }}?v={{ filemtime(public_path('js/trailmap.js')) }}"></script>
<script>
(function () {
    const root = document.querySelector('[data-map-page]');
    const box = root.querySelector('[data-map]');
    const info = root.querySelector('[data-map-info]');
    const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const stars = (n) => '★'.repeat(Math.max(0, Math.min(5, n || 0)));

    const showInfo = (pos, missions) => {
        info.classList.remove('is-in'); void info.offsetWidth; info.classList.add('is-in');
        info.innerHTML = `
            <p class="eyebrow">Pos ${pos}</p>
            ${missions.map((m) => `
                <article class="map-mission">
                    ${m.path_label ? `<span class="badge badge--${m.path === 'side' ? 'item' : 'gold'}">${esc(m.path_label)}</span>` : ''}
                    <h2>${esc(m.title)}</h2>
                    <p class="map-mission__meta">
                        <span class="badge badge--muted">${esc(m.category_label || m.category || '')}</span>
                        ${m.ar_type_label ? `<span class="badge badge--place">AR: ${esc(m.ar_type_label)}</span>` : ''}
                        ${m.difficulty ? `<span class="stars" title="Tingkat kesulitan">${stars(m.difficulty)}</span>` : ''}
                    </p>
                    ${m.description ? `<p>${esc(m.description)}</p>` : ''}
                    ${m.objective ? `<p><strong>Tantangan:</strong> ${esc(m.objective)}</p>` : ''}
                    <dl class="map-mission__facts">
                        ${m.reward ? `<div><dt>Hadiah</dt><dd>${esc(m.reward)}</dd></div>` : ''}
                        <div><dt>Biaya stamina</dt><dd>${m.stamina_cost ?? 0}</dd></div>
                        <div><dt>Clue Card</dt><dd>${m.gives_clue ? (m.clue_card ? '🗝️ ' + esc(m.clue_card.name) : '🗝️ Ya') : '—'}</dd></div>
                    </dl>
                </article>`).join('')}`;
    };

    fetch(root.dataset.api, { headers: { Accept: 'application/json' } })
        .then((r) => r.json())
        .then((body) => {
            const missions = body.data || [];
            if (!missions.length) { box.innerHTML = '<p class="muted center table-msg">Belum ada misi aktif.</p>'; return; }
            const map = JejakMap.render(box, { image: @json(asset('images/board.jpg')), missions, onSelect: showInfo });
            // /peta#pos-3 (dari pencarian Ctrl+K) langsung membuka Pos 3
            const m = location.hash.match(/^#pos-(\d+)$/);
            const first = m && map.positions.includes(Number(m[1])) ? Number(m[1]) : map.positions[0];
            map.select(first);
            if (m) box.scrollIntoView({ behavior: 'smooth', block: 'center' });
        })
        .catch(() => { box.innerHTML = '<p class="error center table-msg">Peta gagal dimuat. Coba muat ulang halaman.</p>'; });
})();
</script>
@endpush
@endsection
