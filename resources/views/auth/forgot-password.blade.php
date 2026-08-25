<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lupa Password - Suratify</title>
    <link rel="preconnect" href="https://unpkg.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
</head>
<body class="auth-body">

    <div class="auth-card">

        <div class="auth-logo">
            <span class="icon">
                <ion-icon name="key-outline"></ion-icon>
            </span>
            <h1>Lupa Password</h1>
            <p class="auth-desc">Masukkan email akun Anda. Kami akan mengirimkan tautan untuk mengatur ulang password.</p>
        </div>

        @if (session('status'))
            <div class="auth-alert success">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="auth-alert error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <div class="input-wrap">
                    <span class="icon">
                        <ion-icon name="mail-outline"></ion-icon>
                    </span>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                        placeholder="nama@stmikbandung.ac.id" required autofocus>
                </div>
            </div>

            <button type="submit" class="btn-login">
                <ion-icon name="send-outline"></ion-icon>
                Kirim Tautan Reset
            </button>
        </form>

        <div class="auth-footer">
            <p><a href="{{ route('login') }}"><ion-icon name="arrow-back-outline" style="vertical-align:middle;"></ion-icon> Kembali ke halaman masuk</a></p>
        </div>

    </div>

    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>
