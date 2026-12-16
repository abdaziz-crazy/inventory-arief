@extends('layouts.app')
@section('title', $barang->exists ? 'Edit Barang' : 'Tambah Barang')

@section('content')
<div class="page-title">
    <h2>{{ $barang->exists ? 'Edit Barang' : 'Tambah Barang' }}</h2>
</div>
<section class="card">
    <form method="POST" enctype="multipart/form-data"
        action="{{ $barang->exists ? route('barang.update', $barang) : route('barang.store') }}">
        @csrf
        @if($barang->exists) @method('PUT') @endif
        <div class="form-grid">
            <div class="field full"><label for="nama">Nama barang</label>
                <input class="input" id="nama" name="nama" value="{{ old('nama', $barang->nama) }}" required>
            </div>
            <div class="field"><label for="kategori_id">Kategori</label>
                <select class="select" id="kategori_id" name="kategori_id" required>
                    <option value="">Pilih kategori</option>
                    @foreach($kategoris as $k)<option value="{{ $k->id }}" @selected(old('kategori_id', $barang->kategori_id) == $k->id)>{{ $k->nama }}</option>@endforeach
                </select>
            </div>
            <div class="field"><label for="harga">Harga (Rp)</label>
                <input class="input" id="harga" type="number" min="0" name="harga" value="{{ old('harga', $barang->harga) }}" required>
            </div>
            <div class="field"><label for="stok">Stok</label>
                <input class="input" id="stok" type="number" min="0" name="stok" value="{{ old('stok', $barang->stok ?? 0) }}" required>
            </div>
            <div class="field"><label for="stok_minimum">Batas stok menipis</label>
                <input class="input" id="stok_minimum" type="number" min="0" name="stok_minimum" value="{{ old('stok_minimum', $barang->stok_minimum) }}" required>
            </div>
            <div class="field full"><label for="gambar">Gambar (opsional, maks. 2 MB)</label>
                <input class="input" id="gambar" type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">
                @if($barang->gambar_url)<div class="thumb" style="width:80px;height:64px;margin-top:6px"><img src="{{ $barang->gambar_url }}" alt=""></div>@endif
            </div>
            <div class="field full" style="flex-direction:row;gap:10px">
                <button class="btn blue" type="submit">Simpan</button>
                <a class="btn light" href="{{ route('barang.index') }}">Batal</a>
            </div>
        </div>
    </form>
</section>
@endsection