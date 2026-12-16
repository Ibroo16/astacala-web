{{--
    Tampilan error bertema "Jejak di Atas Langit".
    Sengaja berdiri sendiri (tanpa layout utama, tanpa database, tanpa session)
    supaya tetap tampil walaupun server sedang bermasalah.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $code }} · {{ $title }} · Jejak di Atas Langit</title>
    <link rel="icon" href="/favicon.ico" sizes="48x48">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <style>
        @font-face { font-family: "Cinzel"; src: url("/fonts/cinzel-latin-900-normal.woff2") format("woff2"); font-weight: 900; font-display: swap; }
        @font-face { font-family: "Cinzel"; src: url("/fonts/cinzel-latin-700-normal.woff2") format("woff2"); font-weight: 700; font-display: swap; }
        @font-face { font-family: "Crimson Pro"; src: url("/fonts/crimson-pro-latin-400-normal.woff2") format("woff2"); font-weight: 400; font-display: swap; }
        @font-face { font-family: "Crimson Pro"; src: url("/fonts/crimson-pro-latin-400-italic.woff2") format("woff2"); font-style: italic; font-display: swap; }
        * { box-sizing: border-box; }
        html, body { margin: 0; height: 100%; }
        body {
            font-family: "Crimson Pro", Georgia, serif; color: #f6ead0; overflow: hidden;
            background: radial-gradient(ellipse at 50% 30%, #4a2f19 0%, #2b1a0e 55%, #140b05 100%);
            display: grid; place-items: center; min-height: 100vh;
        }
        .scene { position: absolute; inset: auto 0 0 0; height: 46vh; pointer-events: none; }
        .scene svg { width: 100%; height: 100%; display: block; }
        .fog { position: absolute; left: -50%; width: 200%; height: 90px; border-radius: 50%;
               background: radial-gradient(ellipse at center, rgba(246,234,208,.16), transparent 70%); animation: fog linear infinite; }
        .fog--1 { bottom: 18vh; animation-duration: 38s; }
        .fog--2 { bottom: 8vh; animation-duration: 55s; animation-direction: reverse; opacity: .8; }
        .fog--3 { bottom: 28vh; animation-duration: 70s; opacity: .55; }
        @keyframes fog { from { transform: translateX(-12%); } to { transform: translateX(12%); } }
        .stars i { position: absolute; width: 3px; height: 3px; border-radius: 50%; background: #fff3c4; animation: tw 3s ease-in-out infinite; }
        @keyframes tw { 50% { opacity: .2; } }

        main { position: relative; z-index: 2; text-align: center; padding: 2rem 1.2rem 34vh; max-width: 640px; }
        .compass { width: 108px; height: 108px; margin: 0 auto 1rem; filter: drop-shadow(0 6px 14px rgba(0,0,0,.5)); }
        .compass .needle { transform-origin: 50px 50px; animation: {{ $needle ?? 'search' }} 3.2s cubic-bezier(.5,-.3,.4,1.4) infinite; }
        @keyframes search { 0% { transform: rotate(0); } 25% { transform: rotate(140deg); } 45% { transform: rotate(80deg); } 70% { transform: rotate(250deg); } 100% { transform: rotate(360deg); } }
        @keyframes steady { 0%, 100% { transform: rotate(-8deg); } 50% { transform: rotate(8deg); } }
        @keyframes spin { to { transform: rotate(360deg); } }
        .code {
            font: 900 clamp(4.5rem, 16vw, 8rem)/1 "Cinzel", Georgia, serif; letter-spacing: .04em; margin: 0;
            background: linear-gradient(100deg, #8f6420 0%, #e9c06a 40%, #fff1b8 50%, #e9c06a 60%, #8f6420 100%);
            background-size: 250% 100%; -webkit-background-clip: text; background-clip: text; color: transparent;
            animation: shine 5s ease-in-out infinite;
        }
        @keyframes shine { 0%, 100% { background-position: 100% 0; } 50% { background-position: 0 0; } }
        h1 { font: 700 clamp(1.3rem, 4vw, 1.8rem) "Cinzel", Georgia, serif; margin: .4rem 0 .6rem; color: #f6ead0; }
        p { font-size: 1.2rem; line-height: 1.5; color: #d9c49a; margin: 0 auto 1.6rem; }
        .actions { display: flex; gap: .7rem; justify-content: center; flex-wrap: wrap; }
        .btn { font: 700 .9rem "Cinzel", Georgia, serif; letter-spacing: .04em; text-decoration: none; padding: .75rem 1.3rem; border-radius: 8px;
               border: 2px solid #8f6420; color: #2b1a0e; background: linear-gradient(#e9c06a, #c48f32); transition: transform .15s, filter .15s; cursor: pointer; }
        .btn:hover { transform: translateY(-2px); filter: brightness(1.08); }
        .btn--ghost { background: transparent; color: #f6ead0; border-color: rgba(233,192,106,.6); }
        .meta { margin-top: 1.4rem; font-size: .9rem; color: #9c8762; font-style: italic; }
        main > * { animation: rise .8s cubic-bezier(.2,.8,.2,1) both; }
        main > :nth-child(2) { animation-delay: .1s; } main > :nth-child(3) { animation-delay: .2s; }
        main > :nth-child(4) { animation-delay: .3s; } main > :nth-child(5) { animation-delay: .4s; }
        @keyframes rise { from { opacity: 0; transform: translateY(18px); } }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; } }
    </style>
</head>
<body>
    <div class="stars" aria-hidden="true">
        @foreach ([[8,12],[22,6],[35,18],[61,9],[74,15],[88,7],[47,4],[14,28],[92,24]] as [$x, $y])
            <i style="left:{{ $x }}%;top:{{ $y }}%;animation-delay:{{ $loop->index * .4 }}s"></i>
        @endforeach
    </div>

    <main>
        <svg class="compass" viewBox="0 0 100 100" aria-hidden="true">
            <circle cx="50" cy="50" r="46" fill="#2b1a0e" stroke="#c9973b" stroke-width="5"/>
            <circle cx="50" cy="50" r="36" fill="none" stroke="rgba(233,192,106,.35)" stroke-width="1.5" stroke-dasharray="3 5"/>
            <text x="50" y="21" text-anchor="middle" font-size="11" font-family="Cinzel, Georgia, serif" font-weight="700" fill="#e9c06a">U</text>
            <g class="needle"><path d="M50 14 L57 50 L50 86 L43 50 Z" fill="#e9c06a"/><path d="M50 14 L57 50 L43 50 Z" fill="#c0392b"/><circle cx="50" cy="50" r="5" fill="#2b1a0e" stroke="#e9c06a" stroke-width="2"/></g>
        </svg>
        <p class="code">{{ $code }}</p>
        <h1>{{ $title }}</h1>
        <p>{{ $message }}</p>
        <div class="actions">
            @yield('actions')
            <a class="btn" href="/">Kembali ke Perkemahan</a>
            <a class="btn btn--ghost" href="/peta">Lihat Peta Jalur</a>
        </div>
        @isset($hint)<p class="meta">{{ $hint }}</p>@endisset
    </main>

    <div class="scene" aria-hidden="true">
        <span class="fog fog--3"></span>
        <svg viewBox="0 0 1440 400" preserveAspectRatio="none">
            <path d="M0 400 L0 250 L180 140 L300 220 L470 90 L620 210 L760 120 L900 230 L1060 100 L1220 220 L1440 150 L1440 400 Z" fill="#3a2414"/>
            <path d="M0 400 L0 300 L140 230 L320 310 L520 200 L700 300 L880 220 L1080 310 L1260 230 L1440 290 L1440 400 Z" fill="#26170b"/>
            <path d="M440 118 L470 90 L500 120 L486 114 L470 128 L456 112 Z M1030 128 L1060 100 L1090 130 L1076 124 L1060 138 L1046 122 Z" fill="#d9c49a" opacity=".7"/>
        </svg>
        <span class="fog fog--1"></span>
        <span class="fog fog--2"></span>
    </div>
</body>
</html>
