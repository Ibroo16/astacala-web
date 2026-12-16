<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dokumentasi API · Jejak di Atas Langit</title>
    <meta name="description" content="Dokumentasi REST API interaktif (OpenAPI / Swagger) untuk boardgame Jejak di Atas Langit.">
    <meta name="theme-color" content="#2b1a0e">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    {{-- Swagger UI disimpan lokal (public/vendor/swagger-ui) supaya tetap jalan tanpa internet --}}
    <link rel="stylesheet" href="{{ asset('vendor/swagger-ui/swagger-ui.css') }}">
    <style>
        @font-face { font-family: "Cinzel"; src: url("{{ asset('fonts/cinzel-latin-700-normal.woff2') }}") format("woff2"); font-weight: 700; }
        @font-face { font-family: "Cinzel"; src: url("{{ asset('fonts/cinzel-latin-900-normal.woff2') }}") format("woff2"); font-weight: 900; }
        :root { --brown: #2b1a0e; --gold: #c9973b; --parchment: #f6ead0; }
        body { margin: 0; background: #faf5ea; }
        .docs-bar { background: var(--brown); border-bottom: 3px solid var(--gold); color: var(--parchment); }
        .docs-bar__in { max-width: 1460px; margin: 0 auto; padding: .7rem 1.2rem; display: flex; align-items: center; gap: 1rem; flex-wrap: wrap; }
        .docs-bar img { height: 46px; filter: drop-shadow(0 2px 3px rgba(0,0,0,.5)); }
        .docs-bar h1 { font: 900 1.1rem "Cinzel", Georgia, serif; letter-spacing: .06em; margin: 0; }
        .docs-bar h1 small { display: block; font: 400 .78rem system-ui, sans-serif; letter-spacing: 0; opacity: .75; }
        .docs-bar nav { margin-left: auto; display: flex; gap: .4rem; flex-wrap: wrap; }
        .docs-bar a { color: var(--parchment); text-decoration: none; font: 700 .8rem "Cinzel", Georgia, serif; padding: .45rem .8rem; border-radius: 6px; border: 1px solid rgba(201,151,59,.5); }
        .docs-bar a:hover { background: rgba(255,255,255,.08); }
        .docs-bar a.gold { background: linear-gradient(#e9c06a, #c48f32); color: var(--brown); border-color: #8f6420; }
        .swagger-ui .topbar { display: none; }
        .swagger-ui .info .title { font-family: "Cinzel", Georgia, serif; color: var(--brown); }
        .swagger-ui .info .title small.version-stamp { background: var(--gold); }
        .swagger-ui .btn.authorize { color: #3f8f5e; border-color: #3f8f5e; }
        .swagger-ui .btn.authorize svg { fill: #3f8f5e; }
        .swagger-ui .opblock-tag { font-family: "Cinzel", Georgia, serif; color: var(--brown); }
        .swagger-ui .scheme-container { background: #fffaf0; box-shadow: none; border-top: 1px solid #ecd9b0; border-bottom: 1px solid #ecd9b0; }
        .docs-tip { max-width: 1460px; margin: 1rem auto 0; padding: 0 1.2rem; font: 14px/1.5 system-ui, sans-serif; color: #5a3f28; }
        .docs-tip code { background: #f1e4c6; padding: .05rem .35rem; border-radius: 4px; }
    </style>
</head>
<body>
    <header class="docs-bar">
        <div class="docs-bar__in">
            <a href="{{ route('home') }}" style="border:0;padding:0"><img src="{{ asset('images/logo-jejak.png') }}" alt="Jejak di Atas Langit"></a>
            <h1>Dokumentasi REST API<small>OpenAPI 3 · Swagger UI · base URL <code>{{ url('/api') }}</code></small></h1>
            <nav>
                <a href="{{ asset('docs/openapi.yaml') }}" download>Unduh openapi.yaml</a>
                <a href="{{ url('/api') }}">JSON /api</a>
                <a href="{{ route('home') }}" class="gold">Kembali ke web</a>
            </nav>
        </div>
    </header>
    <p class="docs-tip">Coba langsung: buka <strong>Auth › POST /login</strong>, klik <em>Try it out</em> → <em>Execute</em> (akun demo <code>pemain@astacala.test</code> / <code>password</code>), salin <code>token</code>, lalu klik <strong>Authorize</strong> dan tempel token-nya.</p>
    <div id="swagger"></div>

    <script src="{{ asset('vendor/swagger-ui/swagger-ui-bundle.js') }}"></script>
    <script>
        window.ui = SwaggerUIBundle({
            url: @json(asset('docs/openapi.yaml')) + '?v={{ filemtime(public_path('docs/openapi.yaml')) }}',
            dom_id: '#swagger',
            deepLinking: true,
            docExpansion: 'list',
            defaultModelsExpandDepth: 0,
            persistAuthorization: true,
            displayRequestDuration: true,
            filter: true,
            tryItOutEnabled: false,
            requestInterceptor: (req) => { req.headers['Accept'] = 'application/json'; return req; },
        });
    </script>
</body>
</html>
