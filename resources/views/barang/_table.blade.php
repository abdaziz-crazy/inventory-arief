{{-- Variabel: $items, $start (nomor awal) --}}
<div class="table-wrap">
<table>
    <thead><tr>
        <th>No</th><th>Gambar</th><th>Nama Barang</th><th>Kategori</th><th>Stok</th><th>Harga</th><th>Status</th>
        @if(auth()->user()->isAdmin())<th>Aksi</th>@endif
    </tr></thead>
    <tbody>
    @forelse($items as $b)
        <tr>
            <td>{{ $start + $loop->index }}</td>
            <td><div class="thumb">@if($b->gambar_url)<img src="{{ $b->gambar_url }}" alt="">@else<i class="bi bi-box-seam"></i>@endif</div></td>
            <td>{{ $b->nama }}</td>
            <td>{{ $b->kategori->nama }}</td>
            <td>{{ $b->stok }}</td>
            <td>{{ $b->harga_rp }}</td>
            <td><span class="badge b-{{ strtolower($b->status) }}">{{ $b->status }}</span></td>
            @if(auth()->user()->isAdmin())
            <td><div class="act">
                <a class="e" href="{{ route('barang.edit', $b) }}" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                <form method="POST" action="{{ route('barang.destroy', $b) }}" onsubmit="return confirm('Hapus {{ addslashes($b->nama) }}?')">
                    @csrf @method('DELETE')
                    <button class="d" type="submit" title="Hapus"><i class="bi bi-trash-fill"></i></button>
                </form>
            </div></td>
            @endif
        </tr>
    @empty
        <tr><td colspan="8" class="empty">Belum ada barang yang cocok. @if(auth()->user()->isAdmin())<a href="{{ route('barang.create') }}" style="color:var(--blue);font-weight:600">Tambah barang</a>@endif</td></tr>
    @endforelse
    </tbody>
</table>
</div>
