@extends('layouts.app')
@section('title', 'Barang')

@section('content')
<div class="page-title">
    <h2>Data Barang</h2>
    @if(auth()->user()->isAdmin())
        <div style="display:flex;gap:10px">
            <a class="btn light" href="{{ route('barang.terhapus') }}"><i class="bi bi-trash3"></i> Barang Terhapus</a>
            <a class="btn blue" href="{{ route('barang.create') }}"><i class="bi bi-plus-lg"></i> Tambah Barang</a>
        </div>
    @endif
</div>
<section class="card">
    <form class="filters table-head" method="GET">
        <input class="input" type="search" name="q" placeholder="Cari nama barang..." value="{{ request('q') }}">
        <select class="select" name="kategori">
            <option value="">Semua Kategori</option>
            @foreach($kategoris as $k)<option value="{{ $k->id }}" @selected(request('kategori') == $k->id)>{{ $k->nama }}</option>@endforeach
        </select>
        <select class="select" name="status">
            <option value="">Semua Status</option>
            @foreach(['tersedia' => 'Tersedia', 'menipis' => 'Menipis', 'habis' => 'Habis'] as $v => $t)
                <option value="{{ $v }}" @selected(request('status') === $v)>{{ $t }}</option>
            @endforeach
        </select>
        <button class="btn" type="submit">Cari</button>
    </form>
    @include('barang._table', ['items' => $barangs, 'start' => $barangs->firstItem() ?? 1])
    {{ $barangs->links('pagination.simple') }}
</section>
@endsection
