<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Kios Arieflukman</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
    @php
    $me = auth()->user();
    $peringatan = \App\Models\Barang::whereColumn('stok', '<=', 'stok_minimum' )->count();
        $inisial = strtoupper(substr($me->name, 0, 1));
        @endphp
        <div class="shell">
            <aside class="sidebar">
                <div class="brand">
                    <i class="bi bi-shop"></i>
                    <div><b>KIOS<br>ARIEFLUKMAN</b><small>Inventory System</small></div>
                </div>

                <nav class="nav-menu">
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-house-door-fill"></i> Dashboard</a>
                    <a href="{{ route('barang.index') }}" class="{{ request()->routeIs('barang.*') ? 'active' : '' }}"><i class="bi bi-box-seam-fill"></i> Barang</a>
                    @unless($me->isAdmin())
                    <a href="{{ route('belanja.index') }}" class="{{ request()->routeIs('belanja.*') ? 'active' : '' }}"><i class="bi bi-bag-fill"></i> Belanja</a>
                    @endunless
                    <a href="{{ route('pesanan.index') }}" class="{{ request()->routeIs('pesanan.*') ? 'active' : '' }}"><i class="bi bi-receipt"></i> {{ $me->isAdmin() ? 'Pesanan' : 'Pesanan Saya' }}</a>
                    @if($me->isAdmin())
                    <a href="{{ route('kategori.index') }}" class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}"><i class="bi bi-tags-fill"></i> Kategori</a>
                    @endif
                    <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}"><i class="bi bi-bar-chart-fill"></i> Laporan</a>
                    @if($me->isSuperAdmin())
                    <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}"><i class="bi bi-people-fill"></i> Pengguna</a>
                    <a href="{{ route('log.index') }}" class="{{ request()->routeIs('log.*') ? 'active' : '' }}"><i class="bi bi-journal-text"></i> Log Aktivitas</a>
                    @endif
                    <a href="{{ route('pengaturan.edit') }}" class="{{ request()->routeIs('pengaturan.*') ? 'active' : '' }}"><i class="bi bi-gear-fill"></i> Pengaturan</a>
                </nav>

                <div class="me-card">
                    <div class="online">Online</div>
                    <div class="me-row">
                        <div class="avatar">{{ $inisial }}</div>
                        <div><b>Hy, {{ $me->name }}</b><small>{{ $me->roleLabel() }}</small></div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="logout" type="submit"><i class="bi bi-box-arrow-left"></i> Logout</button>
                    </form>
                </div>
            </aside>

            <main class="main">
                <header class="topbar">
                    <button class="burger" type="button" aria-label="Menu" onclick="document.body.classList.toggle('menu-open')"><i class="bi bi-list"></i></button>
                    <form class="search" action="{{ route('barang.index') }}" method="GET">
                        <i class="bi bi-search"></i>
                        <input id="cari-global" type="search" name="q" placeholder="Cari barang... (Ctrl + K)" value="{{ request('q') }}">
                    </form>
                    <div class="top-right">
                        <a class="bell" href="{{ route('barang.index', ['status' => 'menipis']) }}" title="Stok menipis atau habis">
                            <i class="bi bi-bell"></i>
                            @if($peringatan > 0)<span>{{ $peringatan }}</span>@endif
                        </a>
                        <a class="user-chip" href="{{ route('pengaturan.edit') }}">
                            <div class="avatar">{{ $inisial }}</div><span>Hy, {{ $me->name }}</span>
                        </a>
                    </div>
                </header>

                @if(session('success'))<div class="alert ok">{{ session('success') }}</div>@endif
                @if($errors->any())
                <div class="alert err">
                    <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
                @endif

                @yield('content')
            </main>
        </div>
        <form id="form-idle" method="POST" action="{{ route('logout') }}" hidden
            data-menit="{{ (int) config('kios.idle_minutes', 15) }}" data-ping="{{ route('sesi.ping') }}">
            @csrf
            <input type="hidden" name="idle" value="1">
        </form>
        <script src="{{ asset('js/app.js') }}" defer></script>
        @stack('scripts')
</body>

</html>