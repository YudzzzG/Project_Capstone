<x-dashboard-layout title="Ajukan Surat">
    <div class="welcome">
        <div>
            <h2>Ajukan Surat</h2>
            <p>Pilih kategori surat dan unggah dokumen persyaratan.</p>
        </div>
        <a href="{{ route('mahasiswa.pengajuan-surat.index') }}" class="btn" style="display:inline-flex; align-items:center; gap:6px; background:rgba(255,255,255,0.2); color:#fff; border-radius:10px; padding:10px 20px; font-weight:500; text-decoration:none; position:relative; z-index:1;">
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

    <form action="{{ route('mahasiswa.pengajuan-surat.store') }}" method="POST" enctype="multipart/form-data" id="formPengajuan">
        @csrf

        <div class="formCard" style="max-width:600px; margin:0 auto 20px;">
            <div class="cardHeader">
                <h2><ion-icon name="folder-open-outline" style="margin-right:6px;"></ion-icon>Kategori Surat</h2>
            </div>
            <div style="padding:20px;">
                <div class="form-group" style="margin-bottom:0;">
                    <label style="display:block; font-weight:500; margin-bottom:6px; color:var(--black1);">
                        <ion-icon name="pricetag-outline" style="margin-right:4px;"></ion-icon>Pilih Kategori <span style="color:red;">*</span>
                    </label>
                    <select name="kategori_surat_id" id="kategoriSelect" required
                        style="width:100%; padding:10px 14px; border:2px solid var(--glass-bg); border-radius:8px; background:var(--white); color:var(--black1); font-size:0.95rem; box-sizing:border-box;">
                        <option value="">— Pilih Kategori Surat —</option>
                        @foreach ($kategoriSurats as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_surat_id') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="formCard" style="max-width:600px; margin:0 auto 20px;">
            <div class="cardHeader">
                <h2><ion-icon name="documents-outline" style="margin-right:6px;"></ion-icon>Dokumen Persyaratan</h2>
            </div>
            <div style="padding:20px;">
                <div id="persyaratanList" style="color:var(--black2); text-align:center; padding:20px;">
                    <ion-icon name="document-attach-outline" style="font-size:2rem; opacity:0.3;"></ion-icon><br>
                    Pilih kategori surat terlebih dahulu untuk melihat persyaratan.
                </div>
            </div>
        </div>

        <div style="max-width:600px; margin:0 auto; display:none;" id="submitArea">
            <button type="submit"
                style="width:100%; background:linear-gradient(135deg, #9333ea, #a855f7); color:#fff; border:none; padding:12px 24px; border-radius:8px; font-weight:600; cursor:pointer; font-size:1rem; display:flex; align-items:center; justify-content:center; gap:8px;">
                <ion-icon name="send-outline" style="font-size:1.2rem;"></ion-icon>
                Kirim Pengajuan
            </button>
        </div>
    </form>

    <script>
        const kategoriSelect = document.getElementById('kategoriSelect');
        const persyaratanList = document.getElementById('persyaratanList');
        const submitArea = document.getElementById('submitArea');

        kategoriSelect.addEventListener('change', async function () {
            const id = this.value;
            if (!id) {
                persyaratanList.innerHTML = '<ion-icon name="document-attach-outline" style="font-size:2rem; opacity:0.3;"></ion-icon><br><p style="color:var(--black2);">Pilih kategori surat terlebih dahulu untuk melihat persyaratan.</p>';
                submitArea.style.display = 'none';
                return;
            }

            persyaratanList.innerHTML = '<p><ion-icon name="hourglass-outline" style="animation:spin 1s linear infinite;"></ion-icon> Memuat persyaratan...</p>';

            try {
                const res = await fetch(`{{ url('mahasiswa/pengajuan-surat/persyaratan') }}/${id}`);
                const data = await res.json();

                if (data.length === 0) {
                    persyaratanList.innerHTML = '<ion-icon name="checkmark-circle-outline" style="font-size:2rem; opacity:0.3;"></ion-icon><p style="color:var(--black2);">Tidak ada persyaratan untuk kategori ini.</p>';
                    submitArea.style.display = 'block';
                    return;
                }

                let html = '';
                data.forEach(function (item) {
                    html += `
                        <div style="margin-bottom:16px; text-align:left; padding:14px; border:2px solid var(--glass-bg); border-radius:10px; background:var(--gray);">
                            <label style="display:block; font-weight:500; margin-bottom:6px; color:var(--black1);">
                                <ion-icon name="document-outline" style="margin-right:4px; color:var(--blue);"></ion-icon>
                                ${item.nama}
                                ${item.wajib ? '<span style="color:red;">*</span>' : '<span style="color:var(--black2); font-weight:400; font-size:0.85rem;">(Opsional)</span>'}
                            </label>
                            ${item.keterangan ? `<p style="margin:0 0 8px; font-size:0.85rem; color:var(--black2);"><ion-icon name="information-circle-outline" style="margin-right:3px;"></ion-icon>${item.keterangan}</p>` : ''}
                            <input type="file" name="dokumen[${item.id}]"
                                ${item.wajib ? 'required' : ''}
                                accept=".pdf,.jpg,.jpeg,.png"
                                style="width:100%; font-size:0.9rem;">
                            <p style="margin:4px 0 0; font-size:0.8rem; color:var(--black2);">PDF, JPG, JPEG, PNG (Maks 2MB)</p>
                        </div>
                    `;
                });

                persyaratanList.innerHTML = html;
                submitArea.style.display = 'block';
            } catch (err) {
                persyaratanList.innerHTML = '<p style="color:red;"><ion-icon name="alert-circle-outline" style="margin-right:4px;"></ion-icon>Gagal memuat persyaratan. Coba lagi.</p>';
                submitArea.style.display = 'none';
            }
        });

        if (kategoriSelect.value) {
            kategoriSelect.dispatchEvent(new Event('change'));
        }
    </script>
</x-dashboard-layout>
