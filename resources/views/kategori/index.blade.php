@extends('layouts.app')
@section('title', 'Kategori')

@section('content')
<div class="page-title"><h2>Kategori Barang</h2></div>
<section class="card" style="max-width:640px">
    <form method="POST" action="{{ route('kategori.store') }}" class="filters" style="margin-bottom:14px">
        @csrf
        <input class="input" name="nama" placeholder="Nama kategori baru" required style="flex:1">
        <button class="btn blue" type="submit"><i class="bi bi-plus-lg"></i> Tambah</button>
    </form>
    <div class="table-wrap"><table style="min-width:0">
        <thead><tr><th>Kategori</th><th>Jumlah barang</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($kategoris as $k)
            <tr><td>{{ $k->nama }}</td><td>{{ $k->barangs_count }}</td>
                <td><form class="act" method="POST" action="{{ route('kategori.destroy', $k) }}" onsubmit="return confirm('Hapus kategori {{ addslashes($k->nama) }}?')">
                    @csrf @method('DELETE')<button class="d" type="submit" title="Hapus"><i class="bi bi-trash-fill"></i></button></form></td></tr>
        @empty
            <tr><td colspan="3" class="empty">Belum ada kategori. Tambahkan kategori pertama di atas.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</section>
@endsection
