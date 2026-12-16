@extends('layouts.app')
@section('title', 'Pembayaran')

@section('content')
@php
    $cfg   = config('kios.pembayaran');
    $milik = auth()->id() === $pesanan->user_id;
    $peta  = [
        'belum_bayar'         => ['b-menipis', 'Belum dibayar'],
        'menunggu_verifikasi' => ['b-role-admin', 'Menunggu verifikasi'],
        'lunas'               => ['b-tersedia', 'Lunas'],
        'kedaluwarsa'         => ['b-habis', 'Kedaluwarsa'],
        'dibatalkan'          => ['b-habis', 'Dibatalkan'],
    ];
    [$kelas, $label] = $peta[$pesanan->status_bayar] ?? ['b-menipis', $pesanan->status_bayar];
@endphp

<div class="page-title">
    <h2>Pembayaran {{ $pesanan->kode }}</h2>
    <span class="badge {{ $kelas }}">{{ $label }}</span>
</div>

<section class="card" style="max-width:760px;margin-bottom:16px">
    <h3><i class="bi bi-receipt"></i> Rincian pesanan</h3>
    <p>@foreach($pesanan->items as $i){{ $i->nama }} × {{ $i->jumlah }}<br>@endforeach</p>
    <div class="rincian">
        <span>Total barang</span><b>{{ $pesanan->total_rp }}</b>
        <span>Kode unik</span><b>Rp {{ number_format($pesanan->kode_unik, 0, ',', '.') }}</b>
        <span>Total yang harus ditransfer</span><b class="nominal">{{ $pesanan->total_bayar_rp }}</b>
    </div>
</section>

@if($pesanan->status_bayar === 'belum_bayar')
<section class="card" style="max-width:760px;margin-bottom:16px">
    <h3><i class="bi bi-bank"></i> Cara membayar</h3>
    @if($pesanan->catatan_bayar)
        <div class="alert err">Bukti sebelumnya ditolak: {{ $pesanan->catatan_bayar }}</div>
    @endif
    <ol class="langkah">
        <li>Transfer <b>tepat {{ $pesanan->total_bayar_rp }}</b>. Kode unik sudah termasuk, jangan dibulatkan.</li>
        <li>Tujuan: <b>{{ $cfg['bank'] }}</b>, rekening <span class="secret">{{ $cfg['rekening'] }}</span> a.n. <b>{{ $cfg['atas_nama'] }}</b>.</li>
        <li>Bayar sebelum <b>{{ $pesanan->batas_bayar?->format('d/m/Y H:i') }}</b>. Setelah itu pesanan dibatalkan otomatis.</li>
        <li>Unggah bukti transfer di bawah ini.</li>
    </ol>
</section>

@if($milik)
<section class="card" style="max-width:760px;margin-bottom:16px">
    <h3><i class="bi bi-upload"></i> Unggah bukti transfer</h3>
    <form class="filters" method="POST" action="{{ route('pesanan.bukti.unggah', $pesanan) }}" enctype="multipart/form-data">
        @csrf
        <input class="input" type="file" name="bukti" accept=".jpg,.jpeg,.png,.webp" required>
        <button class="btn blue" type="submit">Kirim bukti</button>
    </form>
    <p class="hint">Format jpg, png, atau webp, maksimal 2 MB. Satu gambar hanya boleh dipakai untuk satu pesanan.</p>
</section>
@endif

@elseif($pesanan->status_bayar === 'menunggu_verifikasi')
<section class="card" style="max-width:760px;margin-bottom:16px">
    <h3><i class="bi bi-hourglass-split"></i> Menunggu verifikasi</h3>
    <p>Bukti transfer sudah diterima. Pengelola akan mencocokkannya dengan mutasi rekening.</p>
    @if($pesanan->bukti_bayar)<a class="btn light" href="{{ route('pesanan.bukti', $pesanan) }}" target="_blank" rel="noopener">Lihat bukti</a>@endif
</section>

@elseif($pesanan->status_bayar === 'lunas')
<section class="card" style="max-width:760px;margin-bottom:16px">
    <h3><i class="bi bi-check-circle-fill"></i> Pembayaran lunas</h3>
    <p>Dikonfirmasi pada {{ $pesanan->dibayar_at?->format('d/m/Y H:i') }}.</p>
</section>

@else
<section class="card" style="max-width:760px;margin-bottom:16px">
    <p>Pesanan ini {{ $pesanan->status_bayar === 'kedaluwarsa' ? 'dibatalkan karena melewati batas waktu pembayaran' : 'sudah dibatalkan' }}. Stok barang telah dikembalikan.</p>
</section>
@endif

<p><a href="{{ route('pesanan.index') }}" style="color:var(--blue);font-weight:600">&larr; Kembali ke daftar pesanan</a></p>
@endsection