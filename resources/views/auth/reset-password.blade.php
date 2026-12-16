<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="no-referrer">
    <title>Password Baru - Kios Arieflukman</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="login-wrap">
    <form class="login-card" method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="brand"><i class="bi bi-key-fill"></i><div><b>PASSWORD BARU</b><small>Kios Arieflukman</small></div></div>

        @if($errors->any())
            <div class="alert err"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        <div class="field"><label for="email">Email</label>
            <input class="input" id="email" type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email"></div>
        <div class="field"><label for="password">Password baru</label>
            <input class="input" id="password" type="password" name="password" required autofocus autocomplete="new-password"></div>
        <div class="field"><label for="password_confirmation">Ulangi password baru</label>
            <input class="input" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"></div>

        <p class="hint">Password minimal 8 karakter dan memuat huruf besar, huruf kecil, angka, dan simbol.</p>
        <button class="btn blue" type="submit">Simpan password</button>
    </form>
</div>
</body>
</html>