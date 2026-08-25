<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Suratify') }} - Daftar</title>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">

    <style>
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg);
            padding: 20px;
        }
        .auth-card {
            background: var(--white);
            border: 2px solid var(--glass-border);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: var(--boxShadow);
        }
        .auth-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .auth-logo .icon {
            width: 60px; height: 60px;
            background: linear-gradient(135deg, #9333ea, #a855f7);
            border-radius: 16px;
            display: inline-flex; align-items: center; justify-content: center;
            margin-bottom: 12px;
        }
        .auth-logo .icon ion-icon { font-size: 1.8rem; color: #fff; }
        .auth-logo h1 { font-size: 1.6rem; color: var(--black1); margin: 0; }
        .auth-logo p { color: var(--black2); margin-top: 4px; font-size: 0.95rem; }
        .form-group { margin-bottom: 18px; }
        .form-group label {
            display: block; font-weight: 600; color: var(--black1);
            margin-bottom: 6px; font-size: 0.9rem;
        }
        .form-group input {
            width: 100%; padding: 10px 14px;
            border: 2px solid var(--glass-bg); border-radius: 10px;
            background: var(--glass-bg); color: var(--black1);
            font-size: 0.95rem; box-sizing: border-box;
        }
        .form-group input:focus { outline: none; border-color: #a855f7; }
        .auth-submit {
            width: 100%; padding: 12px;
            background: linear-gradient(135deg, #9333ea, #a855f7);
            color: #fff; border: none; border-radius: 10px;
            font-size: 1rem; font-weight: 600; cursor: pointer;
            margin-top: 6px;
        }
        .auth-error {
            background: #f8d7da; color: #721c24;
            padding: 10px 14px; border-radius: 10px;
            margin-bottom: 18px; font-size: 0.9rem;
        }
        .auth-footer {
            text-align: center; margin-top: 20px;
            color: var(--black2); font-size: 0.88rem;
        }
        .auth-footer a { color: #a855f7; text-decoration: none; font-weight: 500; }
        .auth-footer a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-logo">
                <div class="icon">
                    <ion-icon name="document-text-outline"></ion-icon>
                </div>
                <h1>Suratify</h1>
                <p>Sistem Pengajuan Surat Digital</p>
            </div>

            @if ($errors->any())
                <div class="auth-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label for="name">Nama</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                        placeholder="Masukkan nama lengkap">
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                        placeholder="Masukkan email">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="new-password"
                        placeholder="Masukkan password">
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        autocomplete="new-password" placeholder="Ulangi password">
                </div>

                <button type="submit" class="auth-submit">Daftar</button>
            </form>

            <div class="auth-footer">
                <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.setAttribute('data-theme', savedTheme || (prefersDark ? 'dark' : 'light'));
        })();
    </script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>
