<x-dashboard-layout title="Tambah Mahasiswa">
    <div class="welcome">
        <div>
            <h2>Tambah Mahasiswa</h2>
            <p>Buat akun mahasiswa baru.</p>
        </div>
        <a href="{{ route('admin.mahasiswa.index') }}" style="display:inline-flex; align-items:center; gap:6px; background:rgba(255,255,255,0.2); color:#fff; border-radius:10px; padding:10px 20px; font-weight:500; text-decoration:none; position:relative; z-index:1;">
            <ion-icon name="arrow-back-outline" style="font-size:1.1rem;"></ion-icon>
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div style="background:#f8d7da; color:#721c24; padding:12px 16px; border-radius:10px; margin-bottom:20px; font-weight:500;">
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="max-width:600px; margin:0 auto; background:#fff; border:1px solid #f3e8ff; border-radius:14px; box-shadow:0 2px 12px rgba(0,0,0,0.05); overflow:hidden;">
        <div style="padding:16px 20px; border-bottom:1px solid #f3e8ff; display:flex; align-items:center; gap:8px;">
            <ion-icon name="person-add-outline" style="color:#9333ea; font-size:1.2rem;"></ion-icon>
            <h2 style="margin:0; font-size:1rem; font-weight:600; color:#1e1b4b;">Data Mahasiswa</h2>
        </div>

        <form action="{{ route('admin.mahasiswa.store') }}" method="POST" style="padding:20px;">
            @csrf

            <div style="margin-bottom:16px;">
                <label style="display:block; font-weight:500; margin-bottom:6px; color:#374151; font-size:0.88rem;">
                    <ion-icon name="person-outline" style="margin-right:4px; vertical-align:middle;"></ion-icon>Nama Lengkap <span style="color:#ef4444;">*</span>
                </label>
                <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Budi Santoso"
                    style="width:100%; padding:10px 14px; border:1px solid #dcdce6; border-radius:10px; background:#fff; color:#1e1b4b; font-size:0.9rem; font-family:inherit; box-sizing:border-box;">
            </div>

            <div style="margin-bottom:16px;">
                <label style="display:block; font-weight:500; margin-bottom:6px; color:#374151; font-size:0.88rem;">
                    <ion-icon name="school-outline" style="margin-right:4px; vertical-align:middle;"></ion-icon>Program Studi <span style="color:#ef4444;">*</span>
                </label>
                <select name="prodi" id="prodiSelect" required
                    style="width:100%; padding:10px 14px; border:1px solid #dcdce6; border-radius:10px; background:#fff; color:#1e1b4b; font-size:0.9rem; font-family:inherit; box-sizing:border-box;">
                    <option value="">-- Pilih Prodi --</option>
                    <option value="Teknik Informatika" {{ old('prodi') === 'Teknik Informatika' ? 'selected' : '' }}>Teknik Informatika</option>
                    <option value="Sistem Informasi" {{ old('prodi') === 'Sistem Informasi' ? 'selected' : '' }}>Sistem Informasi</option>
                </select>
            </div>

            <div style="margin-bottom:16px;">
                <label style="display:block; font-weight:500; margin-bottom:6px; color:#374151; font-size:0.88rem;">
                    <ion-icon name="hash-outline" style="margin-right:4px; vertical-align:middle;"></ion-icon>NIM <span style="color:#ef4444;">*</span>
                </label>
                <input type="text" name="nim" id="nimInput" value="{{ old('nim') }}" required placeholder="Contoh: 12230001"
                    style="width:100%; padding:10px 14px; border:1px solid #dcdce6; border-radius:10px; background:#fff; color:#1e1b4b; font-size:0.9rem; font-family:inherit; box-sizing:border-box;">
                <p style="margin:4px 0 0; font-size:0.75rem; color:#9ca3af;" id="nimHint">Pilih prodi terlebih dahulu</p>
            </div>

            <div style="margin-bottom:16px;">
                <label style="display:block; font-weight:500; margin-bottom:6px; color:#374151; font-size:0.88rem;">
                    <ion-icon name="calendar-outline" style="margin-right:4px; vertical-align:middle;"></ion-icon>Angkatan <span style="color:#ef4444;">*</span>
                </label>
                <input type="number" name="angkatan" value="{{ old('angkatan', date('Y')) }}" required min="2000" max="{{ date('Y') + 1 }}"
                    style="width:100%; padding:10px 14px; border:1px solid #dcdce6; border-radius:10px; background:#fff; color:#1e1b4b; font-size:0.9rem; font-family:inherit; box-sizing:border-box;">
            </div>

            <div style="margin-bottom:24px;">
                <label style="display:block; font-weight:500; margin-bottom:6px; color:#374151; font-size:0.88rem;">
                    <ion-icon name="mail-outline" style="margin-right:4px; vertical-align:middle;"></ion-icon>Email <span style="color:#ef4444;">*</span>
                </label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="Contoh: budi@stmikbandung.ac.id"
                    style="width:100%; padding:10px 14px; border:1px solid #dcdce6; border-radius:10px; background:#fff; color:#1e1b4b; font-size:0.9rem; font-family:inherit; box-sizing:border-box;">
                <p style="margin:4px 0 0; font-size:0.75rem; color:#9ca3af;">Password default: <strong>password</strong></p>
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit"
                    style="background:linear-gradient(135deg, #9333ea, #a855f7); color:#fff; border:none; padding:10px 24px; border-radius:10px; font-weight:600; cursor:pointer; font-size:0.9rem; font-family:inherit; display:inline-flex; align-items:center; gap:6px;">
                    <ion-icon name="save-outline"></ion-icon> Simpan
                </button>
                <a href="{{ route('admin.mahasiswa.index') }}"
                    style="display:inline-flex; align-items:center; padding:10px 20px; border-radius:10px; border:1px solid #dcdce6; color:#6b7280; text-decoration:none; font-weight:500; font-size:0.9rem;">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <script>
        var prodi = document.getElementById('prodiSelect');
        var nim = document.getElementById('nimInput');
        var hint = document.getElementById('nimHint');

        function updateHint() {
            var val = prodi.value;
            if (val === 'Teknik Informatika') {
                hint.textContent = 'NIM harus awalan 12 (contoh: 12230001)';
            } else if (val === 'Sistem Informasi') {
                hint.textContent = 'NIM harus awalan 32 (contoh: 32230001)';
            } else {
                hint.textContent = 'Pilih prodi terlebih dahulu';
            }
        }

        prodi.addEventListener('change', updateHint);
        updateHint();
    </script>
</x-dashboard-layout>
