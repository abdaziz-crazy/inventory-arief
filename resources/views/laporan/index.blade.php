@extends('layouts.app')
@section('title', 'Laporan')

@section('content')
<div class="page-title">
    <h2>Laporan Inventaris</h2>
    @if(auth()->user()->isAdmin())
        <a class="btn blue" href="{{ route('laporan.export', request()->query()) }}"><i class="bi bi-download"></i> Unduh CSV</a>
    @endif
</div>

<section class="summary">
    <div class="card"><small>Jumlah jenis barang</small><b>{{ $barangs->count() }}</b></div>
    <div class="card"><small>Total unit stok</small><b>{{ number_format($totalStok, 0, ',', '.') }}</b></div>
    <div class="card"><small>Nilai aset (stok × harga)</small><b>Rp {{ number_format($nilaiAset, 0, ',', '.') }}</b></div>
</section>

<section class="card" style="margin-bottom:16px">
    <form class="filters table-head" method="GET">
        <h3>Daftar Stok</h3>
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
        <button class="btn" type="submit">Terapkan</button>
    </form>
    <div class="table-wrap"><table>
        <thead><tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Stok</th><th>Harga</th><th>Status</th></tr></thead>
        <tbody>
        @forelse($barangs as $b)
            <tr><td>{{ $b->kode }}</td><td>{{ $b->nama }}</td><td>{{ $b->kategori->nama }}</td><td>{{ $b->stok }}</td>
                <td>{{ $b->harga_rp }}</td><td><span class="badge b-{{ strtolower($b->status) }}">{{ $b->status }}</span></td></tr>
        @empty
            <tr><td colspan="6" class="empty">Tidak ada data untuk filter ini.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</section>

<section class="card">
    <h3><i class="bi bi-clock-history"></i> Riwayat Perubahan Stok Terbaru</h3>
    <div class="table-wrap"><table>
        <thead><tr><th>Waktu</th><th>Barang</th><th>Perubahan</th><th>Stok akhir</th><th>Oleh</th><th>Keterangan</th></tr></thead>
        <tbody>
        @forelse($riwayat as $r)
            <tr><td>{{ $r->created_at->format('d/m/Y H:i') }}</td><td>{{ $r->barang->nama ?? '-' }}</td>
                <td>{{ $r->perubahan > 0 ? '+' : '' }}{{ $r->perubahan }}</td><td>{{ $r->stok_setelah }}</td>
                <td>{{ $r->user->name ?? '-' }}</td><td>{{ $r->keterangan }}</td></tr>
        @empty
            <tr><td colspan="6" class="empty">Belum ada perubahan stok.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</section>
@endsection
