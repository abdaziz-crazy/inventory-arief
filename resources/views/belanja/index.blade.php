@extends('layouts.app')
@section('title', 'Belanja')

@section('content')
<div class="page-title"><h2>Belanja Barang</h2></div>

<section class="card" style="margin-bottom:16px">
    <form class="filters" method="GET">
        <input class="input" type="search" name="q" placeholder="Cari nama barang..." value="{{ request('q') }}">
        <select class="select" name="kategori">
            <option value="">Semua Kategori</option>
            @foreach($kategoris as $k)<option value="{{ $k->id }}" @selected(request('kategori') == $k->id)>{{ $k->nama }}</option>@endforeach
        </select>
        <button class="btn" type="submit">Cari</button>
    </form>
</section>

<div class="produk-grid">
@forelse($barangs as $b)
    <div class="card produk">
        <div class="thumb produk-img">@if($b->gambar_url)<img src="{{ $b->gambar_url }}" alt="">@else<i class="bi bi-box-seam"></i>@endif</div>
        <b>{{ $b->nama }}</b>
        <small>{{ $b->kategori->nama }}</small>
        <div class="harga">{{ $b->harga_rp }}</div>
        <small>Stok {{ $b->stok }} @if($b->status === 'Menipis')<span class="badge b-menipis">Menipis</span>@endif</small>
        <form class="beli" method="POST" action="{{ route('belanja.beli', $b) }}">
            @csrf
            <input class="input" type="number" name="jumlah" value="1" min="1" max="{{ $b->stok }}" aria-label="Jumlah {{ $b->nama }}">
            <button class="btn blue" type="submit"><i class="bi bi-bag-plus-fill"></i> Beli</button>
        </form>
    </div>
@empty
    <div class="card empty" style="grid-column:1/-1">Tidak ada barang yang tersedia untuk dibeli saat ini.</div>
@endforelse
</div>
{{ $barangs->links('pagination.simple') }}
@endsection