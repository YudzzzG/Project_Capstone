<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Atur Ulang Password - Suratify</title>
    <link rel="preconnect" href="https://unpkg.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
</head>
<body class="auth-body">

    <div class="auth-card">

        <div class="auth-logo">
            <span class="icon">
                <ion-icon name="lock-closed-outline"></ion-icon>
            </span>
            <h1>Atur Ulang Password</h1>
            <p class="auth-desc">Masukkan password baru Anda di bawah ini.</p>
        </div>

        @if ($errors->any())
            <div class="auth-alert error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.store') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="field">
                <label for="email">Email</label>
                <div class="input-wrap">
                    <span class="icon">
                        <ion-icon name="mail-outline"></ion-icon>
                    </span>
                    <input id="email" type="email" name="email"
                        value="{{ old('email', $request->email) }}" required autofocus
                        placeholder="nama@stmikbandung.ac.id">
                </div>
            </div>

            <div class="field">
                <label for="password">Password Baru</label>
                <div class="input-wrap">
                    <span class="icon">
                        <ion-icon name="lock-closed-outline"></ion-icon>
                    </span>
                    <input id="password" type="password" name="password"
                        placeholder="Masukkan password baru" required>
                </div>
            </div>

            <div class="field">
                <label for="password_confirmation">Konfirmasi Password</label>
                <div class="input-wrap">
                    <span class="icon">
                        <ion-icon name="lock-closed-outline"></ion-icon>
                    </span>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                        placeholder="Ulangi password baru" required>
                </div>
            </div>

            <button type="submit" class="btn-login">
                <ion-icon name="checkmark-outline"></ion-icon>
                Simpan Password Baru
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
