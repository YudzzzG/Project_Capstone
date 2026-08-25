<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Suratify') }} - {{ $title ?? 'Dashboard' }}</title>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
        .content {
            padding: 20px;
        }

        .welcome {
            background: linear-gradient(135deg, #9333ea 0%, #a855f7 50%, #c084fc 100%);
            border-radius: 20px;
            padding: 25px 30px;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 32px rgba(147, 51, 234, 0.3);
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
        }

        .welcome::before {
            content: "";
            position: absolute;
            top: -40%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.06);
            border-radius: 50%;
            pointer-events: none;
        }

        .welcome::after {
            content: "";
            position: absolute;
            bottom: -50%;
            left: 30%;
            width: 250px;
            height: 250px;
            background: rgba(255, 255, 255, 0.04);
            border-radius: 50%;
            pointer-events: none;
        }

        .welcome h2 {
            font-size: 1.5rem;
            font-weight: 600;
        }

        .welcome p {
            opacity: 0.85;
            margin-top: 4px;
        }

        .welcome .welcome-icon {
            font-size: 3.5rem;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-info .user-meta {
            text-align: right;
            line-height: 1.2;
        }

        .user-info .user-meta strong {
            display: block;
            font-size: 0.95rem;
            color: var(--black1);
        }

        .user-info .user-meta span {
            font-size: 0.8rem;
            color: var(--black2);
            text-transform: capitalize;
        }

        .infoCard {
            background: var(--white);
            padding: 20px;
            border-radius: 20px;
            box-shadow: var(--card-shadow-lg);
            border: var(--card-border);
        }

        .infoCard h3 {
            color: var(--blue);
            font-weight: 600;
            margin-bottom: 15px;
        }

        .infoCard .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 15px;
        }

        .infoCard .info-item {
            background: var(--gray);
            border-radius: 12px;
            padding: 15px;
        }

        .infoCard .info-item .label {
            font-size: 0.8rem;
            color: var(--black2);
            margin-bottom: 4px;
        }

        .infoCard .info-item .value {
            font-weight: 500;
            color: var(--black1);
        }

        @media (max-width: 480px) {
            .welcome {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }

        /* ========== Toast Notification ========== */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 99999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            pointer-events: none;
        }
        .toast {
            pointer-events: auto;
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 320px;
            max-width: 420px;
            padding: 16px 18px;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 10px 40px rgba(0,0,0,0.12), 0 2px 8px rgba(0,0,0,0.06);
            border-left: 5px solid;
            font-family: inherit;
            animation: toastSlideIn 0.4s cubic-bezier(0.16,1,0.3,1) forwards;
            position: relative;
            overflow: hidden;
        }
        .toast.toast-out {
            animation: toastSlideOut 0.35s cubic-bezier(0.55,0,1,0.45) forwards;
        }
        .toast-success { border-left-color: #10b981; }
        .toast-error { border-left-color: #ef4444; }
        .toast-warning { border-left-color: #f59e0b; }
        .toast-info { border-left-color: #3b82f6; }
        .toast-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .toast-success .toast-icon { background: #ecfdf5; color: #10b981; }
        .toast-error .toast-icon { background: #fef2f2; color: #ef4444; }
        .toast-warning .toast-icon { background: #fffbeb; color: #f59e0b; }
        .toast-info .toast-icon { background: #eff6ff; color: #3b82f6; }
        .toast-icon ion-icon { font-size: 1.4rem; }
        .toast-body { flex: 1; min-width: 0; }
        .toast-title {
            font-size: 0.88rem;
            font-weight: 600;
            color: #1e1b4b;
            margin: 0 0 2px;
        }
        .toast-msg {
            font-size: 0.8rem;
            color: #6b7280;
            margin: 0;
            line-height: 1.4;
        }
        .toast-close {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            border: none;
            background: transparent;
            color: #9ca3af;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: 0.2s;
            font-size: 1rem;
        }
        .toast-close:hover { background: #f3f4f6; color: #374151; }
        .toast-close ion-icon { font-size: 1.1rem; }
        .toast-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            border-radius: 0 0 14px 0;
            animation: toastProgress 4s linear forwards;
        }
        .toast-success .toast-progress { background: #10b981; }
        .toast-error .toast-progress { background: #ef4444; }
        .toast-warning .toast-progress { background: #f59e0b; }
        .toast-info .toast-progress { background: #3b82f6; }
        @keyframes toastSlideIn {
            from { opacity: 0; transform: translateX(80px) scale(0.95); }
            to { opacity: 1; transform: translateX(0) scale(1); }
        }
        @keyframes toastSlideOut {
            from { opacity: 1; transform: translateX(0) scale(1); }
            to { opacity: 0; transform: translateX(80px) scale(0.9); }
        }
        @keyframes toastProgress {
            from { width: 100%; }
            to { width: 0%; }
        }
        @media (max-width: 480px) {
            .toast-container { top: 10px; right: 10px; left: 10px; }
            .toast { min-width: unset; max-width: unset; }
        }

        /* ========== Welcome Toast ========== */
        .welcome-toast {
            position: fixed;
            top: 20px;
            right: 20px;
            width: 380px;
            max-width: calc(100vw - 40px);
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(147,51,234,0.18), 0 4px 16px rgba(0,0,0,0.08);
            z-index: 999999;
            animation: welcomeSlideIn 0.5s cubic-bezier(0.16,1,0.3,1) forwards;
        }
        .welcome-toast.wt-out {
            animation: welcomeSlideOut 0.35s ease forwards;
        }
        .welcome-toast .wt-top {
            background: linear-gradient(135deg, #9333ea 0%, #a855f7 50%, #c084fc 100%);
            padding: 16px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            overflow: hidden;
        }
        .welcome-toast .wt-top::before {
            content: "";
            position: absolute;
            top: -40%;
            right: -15%;
            width: 100px;
            height: 100px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
        }
        .welcome-toast .wt-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 2px solid rgba(255,255,255,0.4);
            object-fit: cover;
            flex-shrink: 0;
            position: relative;
            z-index: 1;
        }
        .welcome-toast .wt-avatar-placeholder {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 2px solid rgba(255,255,255,0.4);
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            position: relative;
            z-index: 1;
        }
        .welcome-toast .wt-avatar-placeholder ion-icon {
            font-size: 1.3rem;
            color: #fff;
        }
        .welcome-toast .wt-top-text {
            flex: 1;
            position: relative;
            z-index: 1;
        }
        .welcome-toast .wt-top-text h3 {
            margin: 0;
            font-size: 0.9rem;
            font-weight: 700;
            color: #fff;
        }
        .welcome-toast .wt-top-text p {
            margin: 2px 0 0;
            font-size: 0.75rem;
            color: rgba(255,255,255,0.85);
        }
        .welcome-toast .wt-close {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(255,255,255,0.2);
            border: none;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 2;
            transition: 0.2s;
        }
        .welcome-toast .wt-close:hover { background: rgba(255,255,255,0.35); }
        .welcome-toast .wt-close ion-icon { font-size: 0.9rem; color: #fff; }
        @keyframes welcomeSlideIn {
            from { opacity: 0; transform: translateX(100px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes welcomeSlideOut {
            from { opacity: 1; transform: translateX(0); }
            to { opacity: 0; transform: translateX(100px); }
        }
    </style>
</head>

<body>
    @if (session('show_welcome'))
    @php
        $isStaff = auth()->user()->role === 'admin';
    @endphp
    <div class="welcome-toast" id="welcomeToast">
        <div class="wt-top">
            @if (auth()->user()->foto)
                <img src="{{ Storage::url(auth()->user()->foto) }}" alt="{{ auth()->user()->name }}" class="wt-avatar">
            @else
                <div class="wt-avatar-placeholder">
                    <ion-icon name="{{ $isStaff ? 'shield-checkmark-outline' : 'school-outline' }}"></ion-icon>
                </div>
            @endif
            <div class="wt-top-text">
                <h3>Selamat Datang, {{ $isStaff ? auth()->user()->name : (auth()->user()->mahasiswa->nama ?? auth()->user()->name) }}!</h3>
                <p>{{ $isStaff ? 'Panel administrasi Suratify' : 'Sistem Pengajuan Surat Online' }}</p>
            </div>
            <button type="button" class="wt-close" onclick="closeWelcomeToast()">
                <ion-icon name="close-outline"></ion-icon>
            </button>
        </div>
    </div>
    @endif

    @php
        $homeRoute = route(auth()->user()->role === 'admin' ? 'admin.dashboard' : 'mahasiswa.dashboard');

        $pengajuanRoute = match (auth()->user()->role) {
            'admin' => route('admin.pengajuan-surat.index'),
            'mahasiswa' => route('mahasiswa.pengajuan-surat.index'),
            default => '#',
        };

        $profileRoute = route('profile.edit');

        $userFoto = auth()->user()->foto
            ? Storage::url(auth()->user()->foto)
            : asset('assets/imgs/customer01.jpg');
    @endphp

    <div class="container">

        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        {{-- ================= Navigation ================= --}}
        <div class="navigation active">
            <ul>

                <li>
                    <a href="{{ $homeRoute }}">
                        <span class="icon">
                            <ion-icon name="document-text-outline"></ion-icon>
                        </span>
                        <span class="title brand">Suratify</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs(['admin.dashboard', 'mahasiswa.dashboard']) ? 'hovered' : '' }}">
                    <a href="{{ $homeRoute }}">
                        <span class="icon">
                            <ion-icon name="home-outline"></ion-icon>
                        </span>
                        <span class="title">Dashboard</span>
                    </a>
                </li>

                <li class="{{ request()->routeIs(['mahasiswa.pengajuan-surat*', 'admin.pengajuan-surat*']) ? 'hovered' : '' }}">
                    <a href="{{ $pengajuanRoute }}">
                        <span class="icon">
                            <ion-icon name="mail-outline"></ion-icon>
                        </span>
                        <span class="title">Pengajuan Surat</span>
                    </a>
                </li>

                @if (auth()->user()->role === 'admin')
                    <li class="{{ request()->routeIs('admin.kategori-surat*') ? 'hovered' : '' }}">
                        <a href="{{ route('admin.kategori-surat.index') }}">
                            <span class="icon">
                                <ion-icon name="albums-outline"></ion-icon>
                            </span>
                            <span class="title">Kategori Surat</span>
                        </a>
                    </li>

                    <li class="{{ request()->routeIs('admin.mahasiswa*') ? 'hovered' : '' }}">
                        <a href="{{ route('admin.mahasiswa.index') }}">
                            <span class="icon">
                                <ion-icon name="people-outline"></ion-icon>
                            </span>
                            <span class="title">Kelola Mahasiswa</span>
                        </a>
                    </li>

                    <li class="{{ request()->routeIs('admin.persyaratan-surat*') ? 'hovered' : '' }}">
                        <a href="{{ route('admin.persyaratan-surat.index') }}">
                            <span class="icon">
                                <ion-icon name="checkbox-outline"></ion-icon>
                            </span>
                            <span class="title">Persyaratan Surat</span>
                        </a>
                    </li>

                    <li class="{{ request()->routeIs('admin.format-surat*') ? 'hovered' : '' }}">
                        <a href="{{ route('admin.format-surat.index') }}">
                            <span class="icon">
                                <ion-icon name="copy-outline"></ion-icon>
                            </span>
                            <span class="title">Format Surat</span>
                        </a>
                    </li>
                @endif

                <li class="{{ request()->routeIs('profile.edit') ? 'hovered' : '' }}">
                    <a href="{{ $profileRoute }}">
                        <span class="icon">
                            <ion-icon name="settings-outline"></ion-icon>
                        </span>
                        <span class="title">Profil</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <span class="icon">
                            <ion-icon name="log-out-outline"></ion-icon>
                        </span>
                        <span class="title">Logout</span>
                    </a>
                </li>

            </ul>
        </div>

        {{-- ================= Main ================= --}}
        <div class="main active">

            <div class="topbar">

                <div class="toggle">
                    <ion-icon name="menu-outline"></ion-icon>
                </div>

                @if (!request()->routeIs(['profile.edit', 'admin.dashboard', 'mahasiswa.dashboard']))
                    <div class="search">
                        <label>
                            <input type="text" id="top-search" placeholder="Cari surat...">
                            <ion-icon name="search-outline"></ion-icon>
                        </label>
                    </div>
                @endif

                <div class="user-info">
                    <div class="user-meta">
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>{{ auth()->user()->role }}</span>
                    </div>
                    <a href="{{ $profileRoute }}" title="Profil" style="display:flex; align-items:center;">
                        <div class="user">
                            <img src="{{ $userFoto }}" alt="User">
                        </div>
                    </a>
                </div>

            </div>

            <div class="content">
                {{ $slot }}
            </div>

        </div>

    </div>

    <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">
        @csrf
    </form>

    <div class="toast-container" id="toastContainer"></div>

    @if (session('toast_success') || session('toast_error') || session('toast_warning') || session('toast_info') || session('success') || session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                @if (session('toast_success') || session('success'))
                    showToast('success', '{{ str_replace(["'", "\\\\"], ["\\'", ""], session('toast_success') ?? session('success')) }}');
                @endif
                @if (session('toast_error') || session('error'))
                    showToast('error', '{{ str_replace(["'", "\\\\"], ["\\'", ""], session('toast_error') ?? session('error')) }}');
                @endif
                @if (session('toast_warning'))
                    showToast('warning', '{{ str_replace(["'", "\\\\"], ["\\'", ""], session('toast_warning')) }}');
                @endif
                @if (session('toast_info'))
                    showToast('info', '{{ str_replace(["'", "\\\\"], ["\\'", ""], session('toast_info')) }}');
                @endif
            });
        </script>
    @endif

    <script>
        var toastCounter = 0;
        function showToast(type, message, title) {
            var icons = {
                success: 'checkmark-circle',
                error: 'close-circle',
                warning: 'warning',
                info: 'information-circle'
            };
            var titles = {
                success: 'Berhasil',
                error: 'Gagal',
                warning: 'Peringatan',
                info: 'Informasi'
            };
            var id = 'toast-' + (++toastCounter);
            var html = '<div class="toast toast-' + type + '" id="' + id + '">' +
                '<div class="toast-icon"><ion-icon name="' + (icons[type] || 'information-circle') + '"></ion-icon></div>' +
                '<div class="toast-body">' +
                    '<p class="toast-title">' + (title || titles[type] || 'Notifikasi') + '</p>' +
                    '<p class="toast-msg">' + message + '</p>' +
                '</div>' +
                '<button class="toast-close" onclick="dismissToast(\'' + id + '\')"><ion-icon name="close-outline"></ion-icon></button>' +
                '<div class="toast-progress"></div>' +
            '</div>';
            var container = document.getElementById('toastContainer');
            container.insertAdjacentHTML('beforeend', html);
            setTimeout(function() { dismissToast(id); }, 4200);
        }
        function dismissToast(id) {
            var el = document.getElementById(id);
            if (!el || el.classList.contains('toast-out')) return;
            el.classList.add('toast-out');
            setTimeout(function() { el.remove(); }, 350);
        }

        function closeWelcomeToast() {
            var el = document.getElementById('welcomeToast');
            if (!el || el.classList.contains('wt-out')) return;
            el.classList.add('wt-out');
            setTimeout(function() { el.remove(); }, 370);
        }
        setTimeout(function() { closeWelcomeToast(); }, 4000);
    </script>

    <script src="{{ asset('assets/js/main.js') }}"></script>

    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>

</html>
