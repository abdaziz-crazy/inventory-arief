@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@php $admin = auth()->user()->isAdmin(); @endphp

<section class="hero">
    <p>Selamat Datang di</p>
    <h1>KIOS ARIEFLUKMAN</h1>
    <p>Kelola inventaris barang dengan mudah dan efisien.</p>
    <div class="bar"></div>
</section>

<section class="grid-4">
    @php
    $spark = '<svg viewBox="0 0 120 40" fill="none" stroke-width="2" stroke-linecap="round">
        <path d="M0 34 C18 30 26 12 46 22 S78 20 96 12 L120 6" />
    </svg>';
    @endphp
    <div class="card stat c-blue">
        <div class="ico"><i class="bi bi-box-seam-fill"></i></div>
        <div><small>Total Barang</small><b>{{ $stat['total'] }}</b><em>↑ +{{ $stat['tumbuh'] }}% baru 7 hari</em></div>{!! $spark !!}
    </div>
    <div class="card stat c-green">
        <div class="ico"><i class="bi bi-check-lg"></i></div>
        <div><small>Barang Tersedia</small><b>{{ $stat['tersedia'] }}</b><em>{{ $stat['p_tersedia'] }}% dari total</em></div>{!! $spark !!}
    </div>
    <div class="card stat c-orange">
        <div class="ico"><i class="bi bi-exclamation-triangle-fill"></i></div>
        <div><small>Stok Menipis</small><b>{{ $stat['menipis'] }}</b><em>{{ $stat['p_menipis'] }}% dari total</em></div>{!! $spark !!}
    </div>
    <div class="card stat c-purple">
        <div class="ico"><i class="bi bi-bar-chart-fill"></i></div>
        <div><small>Total Kategori</small><b>{{ $stat['kategori'] }}</b></div>{!! $spark !!}
    </div>
</section>

<section class="row-2">
    <div class="card">
        <div class="chart-head">
            <h3><i class="bi bi-bar-chart-fill"></i> Grafik Stok Barang</h3>
            <form method="GET"><select class="select" name="days" onchange="this.form.submit()">
                    @foreach([7 => '7 Hari Terakhir', 14 => '14 Hari Terakhir', 30 => '30 Hari Terakhir'] as $v => $t)
                    <option value="{{ $v }}" @selected($days===$v)>{{ $t }}</option>
                    @endforeach
                </select></form>
        </div>
        <div class="chart-box">
            <canvas id="grafikStok" data-label='@json($label)' data-data='@json($data)'></canvas>
        </div>
    </div>

    <div class="card">
        <h3><i class="bi bi-lightning-charge-fill"></i> Aksi Cepat</h3>
                <div class="quick">
            @if($admin)
                <a class="primary" href="{{ route('barang.create') }}"><i class="bi bi-plus-lg"></i> Tambah Barang</a>
                <a href="{{ route('barang.index') }}"><i class="bi bi-pencil-fill"></i> Edit Barang</a>
                <a href="{{ route('laporan.index') }}"><i class="bi bi-file-earmark-text-fill"></i> Lihat Laporan</a>
                <a class="danger" href="{{ route('barang.index') }}"><i class="bi bi-trash-fill"></i> Hapus Barang</a>
            @else
                <a class="primary" href="{{ route('belanja.index') }}"><i class="bi bi-bag-fill"></i> Belanja</a>
                <a href="{{ route('pesanan.index') }}"><i class="bi bi-receipt"></i> Pesanan Saya</a>
                <a href="{{ route('laporan.index') }}"><i class="bi bi-file-earmark-text-fill"></i> Lihat Laporan</a>
                <a href="{{ route('barang.index') }}"><i class="bi bi-box-seam-fill"></i> Lihat Barang</a>
            @endif
        </div>
        </div>
    </div>
</section>

<section class="card">
    <div class="table-head">
        <h3><i class="bi bi-box-seam-fill"></i> Data Barang</h3>
        <form class="filters" method="GET">
            <input type="hidden" name="days" value="{{ $days }}">
            <input class="input" type="search" name="q" placeholder="Cari nama barang..." value="{{ request('q') }}">
            <button class="btn" type="submit">Cari</button>
            <select class="select" name="kategori" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $k)<option value="{{ $k->id }}" @selected(request('kategori')==$k->id)>{{ $k->nama }}</option>@endforeach
            </select>
        </form>
    </div>
    @include('barang._table', ['items' => $barangs, 'start' => 1])
    <div class="pager"><a href="{{ route('barang.index') }}">Lihat semua barang →</a></div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/chart.umd.min.js') }}" defer></script>
<script src="{{ asset('js/dashboard.js') }}" defer></script>
@endpush