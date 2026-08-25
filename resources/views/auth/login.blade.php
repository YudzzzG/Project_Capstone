<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ __('Masuk') }} - Suratify</title>

    <link rel="preconnect" href="https://unpkg.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
</head>

<body class="auth-body">

    <div class="auth-card">

        <div class="auth-logo">
            <span class="icon">
                <ion-icon name="document-text-outline"></ion-icon>
            </span>
            <h1>Suratify</h1>
            <p class="auth-tag">Sistem Pengajuan Surat Kampus</p>
            <p class="auth-desc">Ajukan surat, pantau status pengajuan, dan terima surat yang sudah jadi langsung dari satu platform.</p>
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

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="field">
                <label for="email">{{ __('Email') }}</label>
                <div class="input-wrap">
                    <span class="icon">
                        <ion-icon name="mail-outline"></ion-icon>
                    </span>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                        placeholder="nama@stmikbandung.ac.id" required autofocus autocomplete="username">
                </div>
            </div>

            <div class="field">
                <label for="password">{{ __('Password') }}</label>
                <div class="input-wrap">
                    <span class="icon">
                        <ion-icon name="lock-closed-outline"></ion-icon>
                    </span>
                    <input id="password" type="password" name="password"
                        placeholder="Masukkan password" required autocomplete="current-password">
                </div>
            </div>

            <div class="auth-options">
                <label>
                    <input type="checkbox" name="remember">
                    {{ __('Ingat saya') }}
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">
                        {{ __('Lupa password?') }}
                    </a>
                @endif
            </div>

            <button type="submit" class="btn-login">
                <ion-icon name="log-in-outline"></ion-icon>
                {{ __('Masuk') }}
            </button>
        </form>

        <div class="auth-footer">
            <p>Silakan masuk dengan akun yang telah terdaftar.</p>
        </div>

    </div>

    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>

</html>
