@extends('layouts.app')
@section('title', $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna')

@section('content')
@php $diriSendiri = $user->exists && $user->id === auth()->id(); @endphp
<div class="page-title"><h2>{{ $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna' }}</h2></div>
<section class="card">
    <form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}">
        @csrf
        @if($user->exists) @method('PUT') @endif
        <div class="form-grid">
            <div class="field"><label for="name">Nama</label>
                <input class="input" id="name" name="name" value="{{ old('name', $user->name) }}" required></div>
            <div class="field"><label for="email">Email</label>
                <input class="input" id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required></div>
            <div class="field"><label for="password">Password {{ $user->exists ? '(kosongkan jika tidak diubah)' : '' }}</label>
                <input class="input" id="password" type="password" name="password" @required(! $user->exists)></div>
            <div class="field"><label for="password_confirmation">Ulangi password</label>
                <input class="input" id="password_confirmation" type="password" name="password_confirmation"></div>
            <div class="field"><label for="role">Role</label>
                <select class="select" id="role" name="role" @disabled($diriSendiri)>
                    @foreach(\App\Models\User::ROLES as $v => $t)
                        <option value="{{ $v }}" @selected(old('role', $user->role) === $v)>{{ $t }}</option>
                    @endforeach
                </select>
                @if($diriSendiri)<input type="hidden" name="role" value="{{ $user->role }}">@endif</div>
            <div class="field" style="justify-content:end">
                <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active)) @disabled($diriSendiri)> Akun aktif</label></div>
            <div class="field full" style="flex-direction:row;gap:10px">
                <button class="btn blue" type="submit">Simpan</button>
                <a class="btn light" href="{{ route('users.index') }}">Batal</a>
            </div>
        </div>
    </form>
</section>
@endsection
