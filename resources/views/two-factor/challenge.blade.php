<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi - Kios Arieflukman</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="login-wrap">
    <div class="login-card">
        <div class="brand"><i class="bi bi-shield-lock-fill"></i><div><b>VERIFIKASI</b><small>Dua langkah</small></div></div>

        @if(session('success'))<div class="alert ok">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert err">{{ $errors->first() }}</div>@endif

        <form method="POST" action="{{ route('two-factor.verify') }}">
            @csrf
            @if($metode === 'email')
                <p class="hint">Kami mengirim kode 6 digit ke <b>{{ $email }}</b>. Kode berlaku 5 menit dan hanya bisa dipakai sekali. Anda juga bisa memakai kode pemulihan.</p>
            @else
                <p class="hint">Masukkan 6 digit kode dari aplikasi authenticator, atau satu kode pemulihan.</p>
            @endif
            <div class="field"><label for="code">Kode</label>
                <input class="input" id="code" name="code" required autofocus maxlength="32"
                       inputmode="text" autocomplete="one-time-code"></div>
            <button class="btn blue" type="submit" style="width:100%;justify-content:center;height:44px">Verifikasi</button>
        </form>

        @if($metode === 'email')
            <form method="POST" action="{{ route('two-factor.kirim-ulang') }}" style="margin-top:12px">
                @csrf
                <button class="btn light" type="submit" style="width:100%;justify-content:center" @disabled($jeda > 0)>
                    {{ $jeda > 0 ? "Kirim ulang kode (tunggu {$jeda} detik)" : 'Kirim ulang kode' }}
                </button>
            </form>
        @endif

        <p class="alt"><a href="{{ $login }}">Kembali ke login</a></p>
    </div>
</div>
</body>
</html>