@extends('layouts.app')
@section('title', 'Barang Terhapus')

@section('content')
<div class="page-title">
    <h2>Barang Terhapus</h2>
    <a class="btn light" href="{{ route('barang.index') }}">← Kembali</a>
</div>
<section class="card">
    <div class="table-wrap"><table>
        <thead><tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Stok</th><th>Dihapus</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($barangs as $b)
            <tr>
                <td>{{ $b->kode }}</td><td>{{ $b->nama }}</td><td>{{ $b->kategori->nama }}</td><td>{{ $b->stok }}</td>
                <td>{{ $b->deleted_at->format('d/m/Y H:i') }}</td>
                <td>
                    <form method="POST" action="{{ route('barang.pulihkan', $b->id) }}" onsubmit="return confirm('Pulihkan {{ addslashes($b->nama) }}?')">
                        @csrf @method('PATCH')
                        <button class="btn blue" style="height:32px;padding:0 12px" type="submit"><i class="bi bi-arrow-counterclockwise"></i> Pulihkan</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty">Tidak ada barang di sampah.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $barangs->links('pagination.simple') }}
</section>
@endsection