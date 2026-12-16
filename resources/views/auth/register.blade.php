<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - Kios Arieflukman</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
    <div class="login-wrap">
        <form class="login-card" method="POST" action="{{ route('register.store') }}">
            @csrf
            <div class="brand"><i class="bi bi-shop"></i>
                <div><b>KIOS ARIEFLUKMAN</b><small>Daftar akun baru</small></div>
            </div>

            @if($errors->any())
            <div class="alert err">
                <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
            @endif

            <div class="field"><label for="name">Nama lengkap</label>
                <input class="input" id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            </div>
            <div class="field"><label for="email">Email</label>
                <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
            </div>
            <div class="field"><label for="password">Password</label>
                <input class="input" id="password" type="password" name="password" required autocomplete="new-password">
            </div>
            <div class="field"><label for="password_confirmation">Ulangi password</label>
                <input class="input" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
            </div>

            <div class="hp" aria-hidden="true">
                <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
            </div>
            <label class="check terms">
                <input type="checkbox" name="terms" value="1" required @checked(old('terms'))>
                <span>Saya telah membaca dan menyetujui <a href="{{ route('terms') }}" target="_blank" rel="noopener">Syarat dan Ketentuan</a></span>
            </label>
            <p class="hint">Password minimal 8 karakter dan memuat huruf besar, huruf kecil, angka, dan simbol.</p>
            <button class="btn blue" type="submit">Daftar</button>
            <p class="alt">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </form>
    </div>
</body>

</html>