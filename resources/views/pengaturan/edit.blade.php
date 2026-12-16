@extends('layouts.app')
@section('title', 'Pengaturan')

@section('content')
<div class="page-title">
    <h2>Pengaturan Akun</h2><span class="badge b-role-{{ $user->role }}">{{ $user->roleLabel() }}</span>
</div>
<section class="card">
    <form method="POST" action="{{ route('pengaturan.update') }}">
        @csrf @method('PUT')
        <div class="form-grid">
            <div class="field"><label for="name">Nama</label>
                <input class="input" id="name" name="name" value="{{ old('name', $user->name) }}" required>
            </div>
            <div class="field"><label for="email">Email</label>
                <input class="input" id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>
            <div class="field full"><label for="current_password">Password saat ini (isi jika ingin ganti password)</label>
                <input class="input" id="current_password" type="password" name="current_password" autocomplete="current-password">
            </div>
            <div class="field"><label for="password">Password baru</label>
                <input class="input" id="password" type="password" name="password" autocomplete="new-password">
            </div>
            <div class="field"><label for="password_confirmation">Ulangi password baru</label>
                <input class="input" id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password">
            </div>
            <div class="field full"><button class="btn blue" type="submit" style="align-self:flex-start">Simpan perubahan</button></div>
        </div>
    </form>
</section>
<section class="card" style="max-width:760px;margin-top:16px">
    <h3><i class="bi bi-shield-lock-fill"></i> Verifikasi dua langkah</h3>
    <p>Status: <b>{{ $user->hasTwoFactor() ? 'Aktif' : 'Belum aktif' }}</b></p>
    <a class="btn blue" href="{{ route('two-factor.index') }}">Kelola</a>
</section>
@endsection