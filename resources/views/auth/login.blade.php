<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Kios Arieflukman</title>
    @if($portal !== 'user')
    <meta name="robots" content="noindex, nofollow">@endif
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
    <div class="login-wrap">
        <form class="login-card" method="POST" action="{{ $action }}">
            @csrf
            <div class="brand"><i class="bi bi-shop"></i>
                <div><b>KIOS ARIEFLUKMAN</b><small>{{ ['user' => 'Inventory System', 'admin' => 'Portal Admin', 'super_admin' => 'Portal Super Admin'][$portal] }}</small></div>
            </div>
            @if($errors->any())<div class="alert err">{{ $errors->first() }}</div>@endif
            @if(session('success'))<div class="alert ok">{{ session('success') }}</div>@endif
            <div class="field"><label for="email">Email</label>
                <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="field"><label for="password">Password</label>
                <input class="input" id="password" type="password" name="password" required>
            </div>
            <label class="check terms">
                <input type="checkbox" name="terms" value="1" required @checked(old('terms'))>
                <span>Saya menyetujui <a href="{{ route('terms') }}" target="_blank" rel="noopener">Syarat dan Ketentuan</a></span>
            </label>
            <label class="check" style="margin-bottom:16px"><input type="checkbox" name="remember"> Ingat saya</label>
            <button class="btn blue" type="submit">Masuk</button>
            <p class="alt"><a href="{{ route('password.request') }}">Lupa password?</a></p>
            @if($portal === 'user')
            <p class="alt">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
            @endif
        </form>
    </div>
</body>

</html>