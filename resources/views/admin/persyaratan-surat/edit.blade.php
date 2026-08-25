<x-dashboard-layout title="Edit Persyaratan Surat">
    <div class="welcome" style="background:linear-gradient(135deg, #9333ea 0%, #a855f7 50%, #c084fc 100%);">
        <div>
            <h2><ion-icon name="create-outline" style="margin-right:6px;"></ion-icon>Edit Persyaratan</h2>
            <p>Perbarui data persyaratan dokumen.</p>
        </div>
        <a href="{{ route('admin.persyaratan-surat.index') }}" class="btn" style="display:inline-flex; align-items:center; gap:6px; background:rgba(255,255,255,0.2); color:#fff; border-radius:10px; padding:10px 20px; font-weight:500; text-decoration:none; position:relative; z-index:1;">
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

    <div class="formCard" style="max-width:600px; margin:0 auto;">
        <div class="cardHeader">
            <h2><ion-icon name="document-attachments-outline" style="margin-right:6px;"></ion-icon>Data Persyaratan</h2>
        </div>

        <form action="{{ route('admin.persyaratan-surat.update', $persyaratanSurat) }}" method="POST" style="padding:20px;">
            @csrf @method('PUT')
            <div class="form-group" style="margin-bottom:16px;">
                <label style="display:block; font-weight:500; margin-bottom:6px; color:var(--black1);">
                    <ion-icon name="folder-outline" style="margin-right:4px;"></ion-icon>Kategori Surat <span style="color:red;">*</span>
                </label>
                <select name="kategori_surat_id" required
                    style="width:100%; padding:10px 14px; border:2px solid var(--glass-bg); border-radius:8px; background:var(--white); color:var(--black1); font-size:0.95rem; box-sizing:border-box;">
                    <option value="">— Pilih Kategori —</option>
                    @foreach ($kategoriSurats as $kategori)
                        <option value="{{ $kategori->id }}" {{ old('kategori_surat_id', $persyaratanSurat->kategori_surat_id) == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" style="margin-bottom:16px;">
                <label style="display:block; font-weight:500; margin-bottom:6px; color:var(--black1);">
                    <ion-icon name="text-outline" style="margin-right:4px;"></ion-icon>Nama Persyaratan <span style="color:red;">*</span>
                </label>
                <input type="text" name="nama" value="{{ old('nama', $persyaratanSurat->nama) }}" required
                    style="width:100%; padding:10px 14px; border:2px solid var(--glass-bg); border-radius:8px; background:var(--white); color:var(--black1); font-size:0.95rem; box-sizing:border-box;">
            </div>

            <div class="form-group" style="margin-bottom:16px;">
                <label style="display:block; font-weight:500; margin-bottom:6px; color:var(--black1);">
                    <ion-icon name="chatbubble-outline" style="margin-right:4px;"></ion-icon>Keterangan
                </label>
                <textarea name="keterangan" rows="3"
                    style="width:100%; padding:10px 14px; border:2px solid var(--glass-bg); border-radius:8px; background:var(--white); color:var(--black1); font-size:0.95rem; box-sizing:border-box; resize:vertical;">{{ old('keterangan', $persyaratanSurat->keterangan) }}</textarea>
            </div>

            <div class="form-group" style="margin-bottom:20px;">
                <label style="display:flex; align-items:center; gap:8px; cursor:pointer; font-weight:500; color:var(--black1);">
                    <input type="hidden" name="wajib" value="0">
                    <input type="checkbox" name="wajib" value="1" {{ old('wajib', $persyaratanSurat->wajib) ? 'checked' : '' }}
                        style="width:18px; height:18px; accent-color:#9333ea;">
                    Wajib diupload
                </label>
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn btn-primary"
                    style="background:linear-gradient(135deg, #9333ea, #a855f7); color:#fff; border:none; padding:10px 24px; border-radius:8px; font-weight:600; cursor:pointer; font-size:0.95rem;">
                    <ion-icon name="save-outline" style="margin-right:4px;"></ion-icon>Simpan
                </button>
                <a href="{{ route('admin.persyaratan-surat.index') }}"
                    style="display:inline-flex; align-items:center; padding:10px 20px; border-radius:8px; border:2px solid var(--glass-bg); color:var(--black2); text-decoration:none; font-weight:500;">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-dashboard-layout>
