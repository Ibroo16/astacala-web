{{--
    Layar loading "Jejak di Atas Langit".
    - Muncul hanya kalau halaman lambat (lebih dari ~0,4 detik). Kalau cepat, tidak terlihat.
    - Juga muncul saat pindah halaman / kirim form yang lambat.
    - Gaya & skrip ditulis langsung di sini supaya tampil sebelum file CSS/JS lain selesai dimuat.
--}}
<div class="loader" id="loader" role="status" aria-live="polite" aria-label="Memuat halaman">
    <div class="loader__sky" aria-hidden="true">
        <span class="loader__cloud loader__cloud--1"></span>
        <span class="loader__cloud loader__cloud--2"></span>
        <span class="loader__cloud loader__cloud--3"></span>
    </div>

    <div class="loader__box">
        <svg class="loader__scene" viewBox="0 0 240 160" aria-hidden="true">
            <defs>
                <linearGradient id="ld-mtn" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#7a5530"/><stop offset="1" stop-color="#3d2614"/>
                </linearGradient>
                <linearGradient id="ld-mtn2" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#5a3d22"/><stop offset="1" stop-color="#2b1a0e"/>
                </linearGradient>
            </defs>
            <circle class="loader__sun" cx="182" cy="40" r="16"/>
            <path d="M0 150 L60 78 L92 108 L132 44 L196 118 L240 92 L240 160 L0 160 Z" fill="url(#ld-mtn2)" opacity=".8"/>
            <path d="M20 160 L118 30 L216 160 Z" fill="url(#ld-mtn)"/>
            <path d="M100 54 L118 30 L136 54 L127 50 L118 58 L109 49 Z" fill="#f6ead0"/>
            {{-- jalur pendakian --}}
            <path id="ld-trail" class="loader__trail" d="M48 156 C80 146 70 128 96 120 S130 112 112 96 S96 78 120 70 S136 52 118 36"/>
            <circle class="loader__hiker" r="4.5"/>
            <g class="loader__flag"><path d="M118 32 V14"/><path d="M118 14 L132 19 L118 24 Z"/></g>
        </svg>

        <div class="loader__compass" aria-hidden="true">
            <svg viewBox="0 0 40 40"><circle cx="20" cy="20" r="17"/><path class="loader__needle" d="M20 6 L24 20 L20 34 L16 20 Z"/></svg>
        </div>

        <p class="loader__title">Jejak di Atas Langit</p>
        <p class="loader__tip" id="loader-tip">Menyiapkan peta pendakian…</p>
        <div class="loader__bar"><span></span></div>
    </div>
</div>

<style>
    .loader {
        position: fixed; inset: 0; z-index: 9999; display: grid; place-items: center; overflow: hidden;
        background: radial-gradient(ellipse at 50% 35%, #4a2f19 0%, #2b1a0e 60%, #1a0f07 100%);
        color: #f6ead0; font-family: "Cinzel", Georgia, serif;
        opacity: 0; visibility: hidden; pointer-events: none;
        animation: ld-show .35s ease .4s forwards;
    }
    .loader.is-done { animation: none; opacity: 0; visibility: hidden; transition: opacity .45s ease, visibility 0s .45s; }
    .loader.is-leaving { animation: ld-show .3s ease .35s forwards; }
    @keyframes ld-show { to { opacity: 1; visibility: visible; pointer-events: auto; } }

    .loader__box { position: relative; text-align: center; width: min(320px, 84vw); }
    .loader__scene { width: 100%; height: auto; display: block; filter: drop-shadow(0 10px 18px rgba(0,0,0,.45)); }
    .loader__sun { fill: #f3d27e; opacity: .85; animation: ld-sun 2.4s ease-in-out infinite; transform-origin: 182px 40px; }
    @keyframes ld-sun { 50% { transform: scale(1.15); opacity: 1; } }
    .loader__trail {
        fill: none; stroke: #f3d27e; stroke-width: 2.4; stroke-linecap: round; stroke-dasharray: 4 5;
        animation: ld-march 1s linear infinite;
    }
    @keyframes ld-march { to { stroke-dashoffset: -18; } }
    .loader__hiker {
        fill: #fff3c4; stroke: #c48f32; stroke-width: 2;
        offset-path: path("M48 156 C80 146 70 128 96 120 S130 112 112 96 S96 78 120 70 S136 52 118 36");
        animation: ld-climb 2.8s cubic-bezier(.45, .05, .55, .95) infinite;
        filter: drop-shadow(0 0 4px #f3d27e);
    }
    @keyframes ld-climb { 0% { offset-distance: 0%; opacity: 0; } 8% { opacity: 1; } 88% { opacity: 1; } 100% { offset-distance: 100%; opacity: 0; } }
    .loader__flag path { fill: #c0392b; stroke: #f6ead0; stroke-width: 1.6; stroke-linejoin: round; }
    .loader__flag { transform-origin: 118px 32px; animation: ld-flag 2.8s ease-in-out infinite; }
    @keyframes ld-flag { 0%, 80% { transform: scaleY(.15); opacity: .3; } 92%, 100% { transform: scaleY(1); opacity: 1; } }

    .loader__compass { position: absolute; right: -6px; top: -6px; width: 46px; height: 46px; }
    .loader__compass circle { fill: rgba(43, 26, 14, .85); stroke: #c48f32; stroke-width: 2.5; }
    .loader__needle { fill: #f3d27e; transform-origin: 20px 20px; animation: ld-needle 2.2s cubic-bezier(.5, -.4, .4, 1.5) infinite; }
    @keyframes ld-needle { 0% { transform: rotate(0); } 40% { transform: rotate(200deg); } 60% { transform: rotate(160deg); } 100% { transform: rotate(360deg); } }

    .loader__title {
        margin: 1rem 0 .2rem; font-weight: 900; font-size: 1.35rem; letter-spacing: .06em;
        background: linear-gradient(100deg, #c48f32 0%, #fff1b8 50%, #c48f32 100%); background-size: 220% 100%;
        -webkit-background-clip: text; background-clip: text; color: transparent;
        animation: ld-shine 2.2s linear infinite;
    }
    @keyframes ld-shine { from { background-position: 120% 0; } to { background-position: -120% 0; } }
    .loader__tip { margin: 0 0 .9rem; font: italic 400 1rem "Crimson Pro", Georgia, serif; color: #d9c49a; min-height: 1.5em; transition: opacity .3s; }
    .loader__tip.is-fading { opacity: 0; }
    .loader__bar { height: 4px; border-radius: 999px; background: rgba(246, 234, 208, .15); overflow: hidden; }
    .loader__bar span {
        display: block; height: 100%; width: 40%; border-radius: 999px;
        background: linear-gradient(90deg, transparent, #f3d27e, transparent);
        animation: ld-bar 1.3s ease-in-out infinite;
    }
    @keyframes ld-bar { from { transform: translateX(-110%); } to { transform: translateX(260%); } }

    .loader__sky { position: absolute; inset: 0; pointer-events: none; }
    .loader__cloud {
        position: absolute; left: -200px; width: 160px; height: 46px; border-radius: 999px;
        background: rgba(246, 234, 208, .08); animation: ld-cloud linear infinite;
    }
    .loader__cloud::before, .loader__cloud::after { content: ""; position: absolute; background: inherit; border-radius: 50%; }
    .loader__cloud::before { width: 70px; height: 70px; left: 24px; top: -34px; }
    .loader__cloud::after { width: 54px; height: 54px; left: 80px; top: -22px; }
    .loader__cloud--1 { top: 18%; animation-duration: 16s; animation-delay: -4s; }
    .loader__cloud--2 { top: 62%; animation-duration: 22s; animation-delay: -13s; transform: scale(.7); }
    .loader__cloud--3 { top: 82%; animation-duration: 19s; animation-delay: -8s; }
    @keyframes ld-cloud { to { left: calc(100% + 200px); } }

    @media (prefers-reduced-motion: reduce) {
        .loader *, .loader *::before, .loader *::after { animation: none !important; }
        .loader__hiker { offset-distance: 100%; }
        .loader__flag { transform: none; opacity: 1; }
    }
</style>

<script>
(function () {
    var el = document.getElementById('loader');
    if (!el) return;
    var tipEl = document.getElementById('loader-tip');
    var tips = [
        'Menyiapkan peta pendakian…',
        'Mengikat tali karmantel…',
        'Memeriksa kompas dan arah angin…',
        'Mengisi logistik regu…',
        'Mengikuti jejak pendaki yang hilang…',
        'Menunggu kabut menipis…',
        'Hampir sampai di pos berikutnya…'
    ];
    var i = Math.floor(Math.random() * tips.length), timer = null;
    tipEl.textContent = tips[i];

    function rotateTips() {
        if (timer) return;
        timer = setInterval(function () {
            tipEl.classList.add('is-fading');
            setTimeout(function () {
                i = (i + 1) % tips.length;
                tipEl.textContent = tips[i];
                tipEl.classList.remove('is-fading');
            }, 300);
        }, 1800);
    }
    function done() {
        el.classList.remove('is-leaving');
        el.classList.add('is-done');
        clearInterval(timer); timer = null;
    }
    rotateTips();

    // selesai saat semua gambar/CSS termuat; paling lama 10 detik supaya tidak macet
    if (document.readyState === 'complete') done();
    else window.addEventListener('load', done);
    setTimeout(done, 10000);

    // kembali lewat tombol Back (halaman dari cache) -> pastikan loader tertutup
    window.addEventListener('pageshow', function (e) { if (e.persisted) done(); });

    // tampil lagi kalau pindah halaman ternyata lambat
    function leaving() {
        el.classList.remove('is-done');
        void el.offsetWidth; // mulai ulang animasi
        el.classList.add('is-leaving');
        rotateTips();
        setTimeout(done, 15000); // jaga-jaga kalau navigasi dibatalkan
    }
    document.addEventListener('click', function (e) {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        var a = e.target.closest && e.target.closest('a[href]');
        if (!a || a.target === '_blank' || a.hasAttribute('download') || a.dataset.noLoader !== undefined) return;
        var raw = a.getAttribute('href') || '';
        if (raw.charAt(0) === '#' || /^(javascript|mailto|tel):/i.test(raw)) return;
        var url = new URL(a.href, location.href);
        if (url.origin !== location.origin) return;
        if (url.pathname === location.pathname && url.search === location.search) return;
        leaving();
    });
    document.addEventListener('submit', function (e) {
        var f = e.target;
        if (e.defaultPrevented || f.dataset.noLoader !== undefined || f.hasAttribute('data-filter')) return;
        // form panel dikirim lewat fetch (preventDefault dipanggil sesudah ini) -> tunggu satu langkah lalu cek
        setTimeout(function () { if (!e.defaultPrevented) leaving(); }, 0);
    });
})();
</script>
