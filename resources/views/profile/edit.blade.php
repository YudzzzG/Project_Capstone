<x-dashboard-layout title="Profil Saya">
    @php
        $user = auth()->user();
        $roleLabel = [
            'admin' => 'Administrator',
            'mahasiswa' => 'Mahasiswa',
        ][$user->role] ?? ucfirst($user->role);

        $userFoto = $user->foto
            ? Storage::url($user->foto)
            : asset('assets/imgs/customer01.jpg');
    @endphp

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">

    <style>
        .settings-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 20px;
        }
        .settings-card {
            background: var(--white);
            border-radius: 16px;
            box-shadow: var(--card-shadow-lg, 0 2px 12px rgba(0,0,0,0.05));
            border: var(--card-border, 1px solid rgba(0,0,0,0.04));
            padding: 24px;
        }
        .settings-card h3 {
            color: var(--blue);
            font-weight: 600;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .settings-card h3 ion-icon { font-size: 1.3rem; }
        .settings-info {
            background: var(--gray);
            border-radius: 12px;
            padding: 6px 16px;
        }
        .settings-info .row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid rgba(128,128,128,0.15);
            font-size: 0.9rem;
        }
        .settings-info .row:last-child { border-bottom: none; }
        .settings-info .k { color: var(--black2); }
        .settings-info .v {
            font-weight: 500;
            color: var(--black1);
            text-align: right;
            word-break: break-word;
        }
        .form-group { margin-bottom: 15px; }
        .form-group label {
            display: block;
            font-size: 0.85rem;
            color: var(--black2);
            margin-bottom: 6px;
            font-weight: 500;
        }
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"] {
            width: 100%;
            padding: 10px 14px;
            border: var(--input-border, 1px solid rgba(0,0,0,0.1));
            border-radius: 10px;
            font-size: 0.9rem;
            outline: none;
            background: var(--input-bg, #fff);
            color: var(--black1);
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
            box-sizing: border-box;
        }
        .form-group input:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(42, 33, 133, 0.12);
        }
        .btn-submit {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--blue);
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 500;
            transition: background 0.25s ease, transform 0.25s ease;
        }
        .btn-submit:hover { background: var(--blue-hover, #7e22ce); transform: translateY(-1px); }
        .error-box {
            background: var(--alert-error-bg, #fee2e2);
            color: var(--alert-error-text, #b91c1c);
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 0.85rem;
            margin-bottom: 15px;
        }
        .error-box ul { margin: 0; padding-left: 18px; }
        .error-box li { margin: 2px 0; }
        .avatar-section {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
        }
        .avatar-preview {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            overflow: hidden;
            background: linear-gradient(135deg, #9333ea, #a855f7);
            flex-shrink: 0;
            border: 3px solid var(--gray);
        }
        .avatar-preview img { width: 100%; height: 100%; object-fit: cover; }
        .avatar-meta { flex: 1; }
        .avatar-meta p { font-size: 0.9rem; color: var(--black1); font-weight: 500; margin-bottom: 2px; }
        .avatar-meta .hint { font-size: 0.78rem; color: var(--black2); }
        .avatar-actions { display: flex; gap: 10px; margin-top: 16px; flex-wrap: wrap; }
        .btn-photo {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            border: none;
            transition: background 0.25s ease, transform 0.25s ease;
        }
        .btn-photo:hover { transform: translateY(-1px); }
        .btn-photo.primary { background: var(--blue); color: #fff; }
        .btn-photo.primary:hover { background: var(--blue-hover, #7e22ce); }
        .btn-photo.secondary {
            background: transparent;
            color: var(--black2);
            border: 1px solid rgba(128,128,128,0.3);
        }
        .btn-photo.secondary:hover { background: var(--gray); }
        .btn-photo:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }
        .crop-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            z-index: 10000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .crop-modal-overlay.active { display: flex; }
        .crop-modal {
            background: var(--white);
            border-radius: 16px;
            padding: 24px;
            max-width: 520px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        .crop-modal h3 {
            color: var(--blue);
            font-weight: 600;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .crop-container {
            width: 100%;
            max-height: 360px;
            overflow: hidden;
            border-radius: 12px;
            background: #000;
            margin-bottom: 16px;
        }
        .crop-container img {
            display: block;
            max-width: 100%;
            max-height: 360px;
        }
        .crop-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>

    <div class="welcome">
        <div>
            <h2>Profil Saya</h2>
            <p>Kelola informasi akun dan keamanan Anda.</p>
        </div>
        <ion-icon class="welcome-icon" name="settings-outline"></ion-icon>
    </div>

    @if (session('status') === 'profile-updated')
        <div class="alert-success">
            <ion-icon name="checkmark-circle-outline" style="font-size:1.2rem;"></ion-icon>
            Profil berhasil diperbarui.
        </div>
    @endif
    @if (session('status') === 'password-updated')
        <div class="alert-success">
            <ion-icon name="checkmark-circle-outline" style="font-size:1.2rem;"></ion-icon>
            Kata sandi berhasil diubah.
        </div>
    @endif
    @if (session('status') === 'foto-updated')
        <div class="alert-success">
            <ion-icon name="checkmark-circle-outline" style="font-size:1.2rem;"></ion-icon>
            Foto profil berhasil diperbarui.
        </div>
    @endif

    <div class="settings-grid">

        <div class="settings-card" style="grid-column: 1 / -1;">
            <h3>
                <ion-icon name="camera-outline"></ion-icon>
                Foto Profil
            </h3>

            <div class="avatar-section">
                <div class="avatar-preview">
                    <img id="currentFoto" src="{{ $userFoto }}" alt="Foto Profil">
                </div>
                <div class="avatar-meta">
                    <p>{{ $user->name }}</p>
                    <span class="hint">Format: JPG, PNG. Maks 2MB. Bisa crop sebelum diunggah.</span>
                </div>
            </div>

            <div class="avatar-actions">
                <button type="button" class="btn-photo primary" onclick="document.getElementById('fotoInput').click();">
                    <ion-icon name="camera-outline"></ion-icon>
                    Ganti Foto
                </button>
            </div>

            <form id="fotoForm" method="POST" action="{{ route('profile.updateFoto') }}" enctype="multipart/form-data" style="display:none;">
                @csrf
                @method('PUT')
                <input type="file" id="fotoInput" name="foto" accept="image/jpg,image/jpeg,image/png">
            </form>

            @error('foto')
                <div class="error-box" style="margin-top:10px;">{{ $message }}</div>
            @enderror
        </div>

        <div class="settings-card">
            <h3>
                <ion-icon name="person-circle-outline"></ion-icon>
                Informasi Akun
            </h3>
            <div class="settings-info">
                <div class="row">
                    <span class="k">Nama</span>
                    <span class="v">{{ $user->name }}</span>
                </div>
                <div class="row">
                    <span class="k">Email</span>
                    <span class="v">{{ $user->email }}</span>
                </div>
                <div class="row">
                    <span class="k">Role</span>
                    <span class="v">{{ $roleLabel }}</span>
                </div>
            </div>
        </div>

        <div class="settings-card">
            <h3>
                <ion-icon name="create-outline"></ion-icon>
                Perbarui Profil
            </h3>
            @if ($errors->has('name') || $errors->has('email'))
                <div class="error-box">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')
                <div class="form-group">
                    <label for="name">Nama</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>
                <button type="submit" class="btn-submit">
                    <ion-icon name="save-outline"></ion-icon>
                    Simpan
                </button>
            </form>
        </div>

        <div class="settings-card">
            <h3>
                <ion-icon name="lock-closed-outline"></ion-icon>
                Ubah Kata Sandi
            </h3>
            @if ($errors->updatePassword->any())
                <div class="error-box">
                    <ul>
                        @foreach ($errors->updatePassword->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="current_password">Kata Sandi Saat Ini</label>
                    <input id="current_password" type="password" name="current_password" required autocomplete="current-password">
                </div>
                <div class="form-group">
                    <label for="password">Kata Sandi Baru</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password">
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Ulangi Kata Sandi Baru</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
                </div>
                <button type="submit" class="btn-submit">
                    <ion-icon name="key-outline"></ion-icon>
                    Ubah Kata Sandi
                </button>
            </form>
        </div>
    </div>

    <div class="crop-modal-overlay" id="cropModal">
        <div class="crop-modal">
            <h3>
                <ion-icon name="crop-outline"></ion-icon>
                Potong Foto
            </h3>
            <div class="crop-container">
                <img id="cropImage" src="" alt="Crop Preview">
            </div>
            <div class="crop-actions">
                <button type="button" class="btn-photo secondary" onclick="cancelCrop();">Batal</button>
                <button type="button" class="btn-photo primary" onclick="applyCrop();">
                    <ion-icon name="checkmark-outline"></ion-icon>
                    Gunakan Foto
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>
    <script>
        var cropper = null;
        var fotoInput = document.getElementById('fotoInput');
        var cropModal = document.getElementById('cropModal');
        var cropImage = document.getElementById('cropImage');

        fotoInput.addEventListener('change', function (e) {
            var file = e.target.files[0];
            if (!file) return;
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file maksimal 2MB.');
                fotoInput.value = '';
                return;
            }
            var reader = new FileReader();
            reader.onload = function (ev) {
                cropImage.src = ev.target.result;
                cropModal.classList.add('active');
                if (cropper) cropper.destroy();
                cropper = new Cropper(cropImage, {
                    aspectRatio: 1,
                    viewMode: 1,
                    dragMode: 'move',
                    autoCropArea: 0.85,
                    responsive: true,
                    background: false,
                });
            };
            reader.readAsDataURL(file);
        });

        function applyCrop() {
            if (!cropper) return;
            var canvas = cropper.getCroppedCanvas({ width: 400, height: 400 });
            canvas.toBlob(function (blob) {
                var reader = new FileReader();
                reader.onload = function (ev) {
                    document.getElementById('currentFoto').src = ev.target.result;
                    var dt = new DataTransfer();
                    var file = new File([blob], 'foto_profile.jpg', { type: 'image/jpeg' });
                    dt.items.add(file);
                    fotoInput.files = dt.files;
                    showConfirmButtons();
                };
                reader.readAsDataURL(blob);
            }, 'image/jpeg', 0.92);
            closeCropModal();
        }

        function cancelCrop() {
            fotoInput.value = '';
            closeCropModal();
        }

        function closeCropModal() {
            cropModal.classList.remove('active');
            if (cropper) { cropper.destroy(); cropper = null; }
        }

        function showConfirmButtons() {
            var actions = document.querySelector('.avatar-actions');
            actions.innerHTML =
                '<div style="display:flex; align-items:center; gap:10px;">' +
                    '<img src="' + document.getElementById('currentFoto').src + '" style="width:48px; height:48px; border-radius:50%; object-fit:cover; border:2px solid var(--gray);">' +
                    '<span style="color:var(--black1); font-weight:500; font-size:0.9rem;">Foto baru siap diunggah</span>' +
                '</div>' +
                '<div style="display:flex; gap:10px;">' +
                    '<button type="button" class="btn-photo secondary" onclick="revertFoto();">Batal</button>' +
                    '<button type="button" class="btn-photo primary" onclick="document.getElementById(\'fotoForm\').submit();">' +
                        '<ion-icon name="checkmark-outline"></ion-icon> Simpan Foto' +
                    '</button>' +
                '</div>';
        }

        function revertFoto() {
            fotoInput.value = '';
            document.getElementById('currentFoto').src = '{{ $userFoto }}';
            var actions = document.querySelector('.avatar-actions');
            actions.innerHTML =
                '<button type="button" class="btn-photo primary" onclick="document.getElementById(\'fotoInput\').click();">' +
                    '<ion-icon name="camera-outline"></ion-icon> Ganti Foto' +
                '</button>';
        }
    </script>

</x-dashboard-layout>
