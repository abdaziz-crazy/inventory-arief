<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Password - Kios Arieflukman</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="login-wrap">
    <form class="login-card" method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="brand"><i class="bi bi-key-fill"></i><div><b>LUPA PASSWORD</b><small>Kios Arieflukman</small></div></div>

        @if(session('success'))<div class="alert ok">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert err">{{ $errors->first() }}</div>@endif

        <p class="hint">Masukkan email akun Anda. Kami akan mengirim tautan untuk membuat password baru.</p>
        <div class="field"><label for="email">Email</label>
            <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"></div>
        <button class="btn blue" type="submit">Kirim tautan</button>
        <p class="alt"><a href="{{ route('login') }}">Kembali ke login</a></p>
    </form>
</div>
</body>
</html>