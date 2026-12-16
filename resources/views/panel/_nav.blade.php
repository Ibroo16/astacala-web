{{-- Menu panel. Semua data di halaman panel dibaca & diubah lewat REST API. --}}
<nav class="panel-nav">
    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
    @if (auth()->user()->is_admin)
        <a href="{{ route('panel.missions') }}" class="{{ request()->routeIs('panel.missions*') ? 'active' : '' }}">Misi</a>
        <a href="{{ route('panel.cards') }}" class="{{ request()->routeIs('panel.cards*') ? 'active' : '' }}">Kartu</a>
    @endif
    <a href="{{ route('panel.sessions') }}" class="{{ request()->routeIs('panel.sessions*') ? 'active' : '' }}">Sesi Permainan</a>
    @if (auth()->user()->is_admin)
        <a href="{{ route('panel.activity') }}" class="{{ request()->routeIs('panel.activity') ? 'active' : '' }}">Log Aktivitas</a>
    @endif
    <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'active' : '' }}">Profil Saya</a>
    <span class="panel-nav__api" title="Halaman ini mengambil data dari REST API">● Data dari REST API</span>
</nav>
