<x-dashboard-layout title="Edit Format Surat">
    <style>
        .upload-zone {
            border: 2px dashed #d4b5f0;
            border-radius: 14px;
            padding: 40px 20px;
            text-align: center;
            background: #faf5ff;
            cursor: pointer;
            transition: 0.2s;
            position: relative;
        }
        .upload-zone:hover, .upload-zone.dragover {
            border-color: #9333ea;
            background: #f3e8ff;
        }
        .upload-zone ion-icon { font-size: 2.4rem; color: #c084fc; display: block; margin-bottom: 8px; }
        .upload-zone p { margin: 0; color: #6b7280; font-size: 0.88rem; }
        .upload-zone .upload-hint { font-size: 0.78rem; color: #9ca3af; margin-top: 4px; }
        .upload-zone input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
        }
        .upload-file-info {
            display: none;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            background: #f5f3ff;
            border: 1px solid #ede9fe;
            border-radius: 10px;
            margin-top: 10px;
        }
        .upload-file-info.show { display: flex; }
        .upload-file-info ion-icon { font-size: 1.4rem; color: #9333ea; }
        .upload-file-info .file-name { flex: 1; font-size: 0.85rem; font-weight: 500; color: #1e1b4b; }
        .upload-file-info .file-size { font-size: 0.78rem; color: #9ca3af; }
        .current-file {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 10px;
            margin-bottom: 10px;
        }
        .current-file ion-icon { font-size: 1.2rem; color: #059669; }
        .current-file span { font-size: 0.85rem; color: #065f46; font-weight: 500; }
    </style>

    <div class="welcome">
        <div>
            <h2>Edit Format Surat</h2>
            <p>Perbarui template format surat.</p>
        </div>
        <a href="{{ route('admin.format-surat.index') }}" style="display:inline-flex; align-items:center; gap:6px; background:rgba(255,255,255,0.2); color:#fff; border-radius:10px; padding:10px 20px; font-weight:500; text-decoration:none; position:relative; z-index:1;">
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
            <ion-icon name="copy-outline" style="color:#9333ea; font-size:1.2rem;"></ion-icon>
            <h2 style="margin:0; font-size:1rem; font-weight:600; color:#1e1b4b;">Data Format Surat</h2>
        </div>

        <form action="{{ route('admin.format-surat.update', $formatSurat) }}" method="POST" enctype="multipart/form-data" style="padding:20px;">
            @csrf @method('PUT')

            <div style="margin-bottom:16px;">
                <label style="display:block; font-weight:500; margin-bottom:6px; color:#374151; font-size:0.88rem;">
                    <ion-icon name="folder-outline" style="margin-right:4px; vertical-align:middle;"></ion-icon>Kategori Surat <span style="color:#ef4444;">*</span>
                </label>
                <select name="kategori_surat_id" required
                    style="width:100%; padding:10px 14px; border:1px solid #dcdce6; border-radius:10px; background:#fff; color:#1e1b4b; font-size:0.9rem; font-family:inherit; box-sizing:border-box;">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategoriSurats as $kategori)
                        <option value="{{ $kategori->id }}" {{ old('kategori_surat_id', $formatSurat->kategori_surat_id) == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom:16px;">
                <label style="display:block; font-weight:500; margin-bottom:6px; color:#374151; font-size:0.88rem;">
                    <ion-icon name="text-outline" style="margin-right:4px; vertical-align:middle;"></ion-icon>Nama Format <span style="color:#ef4444;">*</span>
                </label>
                <input type="text" name="nama" value="{{ old('nama_format', $formatSurat->nama_format) }}" required
                    style="width:100%; padding:10px 14px; border:1px solid #dcdce6; border-radius:10px; background:#fff; color:#1e1b4b; font-size:0.9rem; font-family:inherit; box-sizing:border-box;">
            </div>

            <div style="margin-bottom:24px;">
                <label style="display:block; font-weight:500; margin-bottom:6px; color:#374151; font-size:0.88rem;">
                    <ion-icon name="document-outline" style="margin-right:4px; vertical-align:middle;"></ion-icon>File Template <span style="color:#9ca3af; font-weight:400;">(Kosongkan jika tidak ingin mengganti)</span>
                </label>

                @if ($formatSurat->file_template)
                    <div class="current-file">
                        <ion-icon name="document-text-outline"></ion-icon>
                        <span>{{ basename($formatSurat->file_template) }}</span>
                        <a href="{{ asset('storage/' . $formatSurat->file_template) }}" target="_blank"
                            style="margin-left:auto; font-size:0.78rem; color:#059669; text-decoration:none; font-weight:500;">
                            <ion-icon name="eye-outline" style="vertical-align:middle;"></ion-icon> Lihat
                        </a>
                    </div>
                @endif

                <div class="upload-zone" id="uploadZone">
                    <ion-icon name="cloud-upload-outline"></ion-icon>
                    <p>Ganti dengan file baru?</p>
                    <p class="upload-hint">Format: DOCX, DOC, PDF (Maks 10MB)</p>
                    <input type="file" name="file_template" id="fileInput" accept=".doc,.docx,.pdf">
                </div>
                <div class="upload-file-info" id="fileInfo">
                    <ion-icon name="document-text-outline"></ion-icon>
                    <span class="file-name" id="fileName"></span>
                    <span class="file-size" id="fileSize"></span>
                </div>
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit"
                    style="background:linear-gradient(135deg, #9333ea, #a855f7); color:#fff; border:none; padding:10px 24px; border-radius:10px; font-weight:600; cursor:pointer; font-size:0.9rem; font-family:inherit; display:inline-flex; align-items:center; gap:6px;">
                    <ion-icon name="save-outline"></ion-icon> Simpan
                </button>
                <a href="{{ route('admin.format-surat.index') }}"
                    style="display:inline-flex; align-items:center; padding:10px 20px; border-radius:10px; border:1px solid #dcdce6; color:#6b7280; text-decoration:none; font-weight:500; font-size:0.9rem;">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <script>
        var zone = document.getElementById('uploadZone');
        var input = document.getElementById('fileInput');
        var info = document.getElementById('fileInfo');
        var nameEl = document.getElementById('fileName');
        var sizeEl = document.getElementById('fileSize');

        zone.addEventListener('dragover', function(e) { e.preventDefault(); zone.classList.add('dragover'); });
        zone.addEventListener('dragleave', function() { zone.classList.remove('dragover'); });
        zone.addEventListener('drop', function(e) {
            e.preventDefault();
            zone.classList.remove('dragover');
            if (e.dataTransfer.files.length) {
                input.files = e.dataTransfer.files;
                showFile(e.dataTransfer.files[0]);
            }
        });
        input.addEventListener('change', function() {
            if (input.files.length) showFile(input.files[0]);
        });
        function showFile(file) {
            nameEl.textContent = file.name;
            sizeEl.textContent = (file.size / 1024).toFixed(1) + ' KB';
            info.classList.add('show');
        }
    </script>
</x-dashboard-layout>
