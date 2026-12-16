@extends('layouts.app')
@section('title', 'Verifikasi Dua Langkah')

@section('content')
<div class="page-title">
    <h2>Verifikasi Dua Langkah</h2>
    <span class="badge {{ $aktif ? 'b-tersedia' : 'b-menipis' }}">
        {{ $aktif ? 'Aktif (' . ($metode === 'email' ? 'email' : 'authenticator') . ')' : 'Belum aktif' }}
    </span>
</div>

@if(session('recovery_codes'))
<section class="card" style="max-width:760px;margin-bottom:16px">
    <h3><i class="bi bi-key-fill"></i> Kode pemulihan</h3>
    <p>Simpan kode ini di tempat aman. Setiap kode hanya bisa dipakai sekali, dan tidak akan ditampilkan lagi.</p>
    <div class="kode-grid">@foreach(session('recovery_codes') as $c)<span>{{ $c }}</span>@endforeach</div>
</section>
@endif

@if(! $aktif)
    @if($wajib)<div class="alert err" style="max-width:760px">Peran Anda wajib mengaktifkan verifikasi dua langkah.</div>@endif

    <section class="card" style="max-width:760px;margin-bottom:16px">
        <h3><i class="bi bi-phone-fill"></i> Pilihan 1: aplikasi authenticator</h3>
        <ol class="langkah">
            <li>Pasang Google Authenticator, Microsoft Authenticator, atau Authy di HP Anda.</li>
            <li>Pilih tambah akun, lalu pilih <b>masukkan kunci setup</b> (jenis: berbasis waktu).</li>
            <li>Isi nama akun dengan email Anda, dan kunci dengan kode ini:</li>
        </ol>
        <p><span class="secret">{{ trim(chunk_split($secret, 4, ' ')) }}</span></p>
        <form class="filters" method="POST" action="{{ route('two-factor.confirm') }}" style="margin-top:14px">
            @csrf
            <input type="hidden" name="metode" value="app">
            <input class="input" name="code" placeholder="Kode 6 digit" inputmode="numeric" maxlength="7" autocomplete="one-time-code" required>
            <button class="btn blue" type="submit">Aktifkan</button>
        </form>
    </section>

    @if($emailBoleh)
    <section class="card" style="max-width:760px">
        <h3><i class="bi bi-envelope-fill"></i> Pilihan 2: kode lewat email</h3>
        <p>Setiap login, kode 6 digit dikirim ke <b>{{ $email }}</b>. Kirim kode dulu untuk memastikan email Anda bisa dibuka.</p>
        <form method="POST" action="{{ route('two-factor.email.kirim') }}" style="margin-bottom:12px">
            @csrf
            <button class="btn light" type="submit" @disabled($jeda > 0)>
                {{ $jeda > 0 ? "Kirim kode (tunggu {$jeda} detik)" : 'Kirim kode ke email' }}
            </button>
        </form>
        <form class="filters" method="POST" action="{{ route('two-factor.confirm') }}">
            @csrf
            <input type="hidden" name="metode" value="email">
            <input class="input" name="code" placeholder="Kode dari email" inputmode="numeric" maxlength="7" autocomplete="one-time-code" required>
            <button class="btn blue" type="submit">Aktifkan lewat email</button>
        </form>
    </section>
    @endif
@else
<section class="card" style="max-width:760px;margin-bottom:16px">
    <h3><i class="bi bi-arrow-repeat"></i> Buat ulang kode pemulihan</h3>
    <p>Kode pemulihan lama tidak berlaku lagi setelah dibuat ulang.</p>
    <form class="filters" method="POST" action="{{ route('two-factor.recovery') }}">
        @csrf
        <input class="input" type="password" name="password" placeholder="Password saat ini" required autocomplete="current-password">
        <button class="btn" type="submit">Buat ulang</button>
    </form>
</section>

<section class="card" style="max-width:760px">
    <h3><i class="bi bi-shield-x"></i> Matikan verifikasi dua langkah</h3>
    @if($wajib)
        <p>Peran Anda wajib memakai verifikasi dua langkah, jadi fitur ini tidak dapat dimatikan.</p>
    @else
        <form class="filters" method="POST" action="{{ route('two-factor.disable') }}" data-confirm="Matikan verifikasi dua langkah?">
            @csrf @method('DELETE')
            <input class="input" type="password" name="password" placeholder="Password saat ini" required autocomplete="current-password">
            <button class="btn light" style="color:#b91c1c" type="submit">Matikan</button>
        </form>
    @endif
</section>
@endif
@endsection