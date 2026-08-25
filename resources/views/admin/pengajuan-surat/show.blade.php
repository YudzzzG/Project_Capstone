<x-dashboard-layout title="Detail Pengajuan">

    <style>
        .detailCard {
            background: var(--white);
            padding: 25px 30px;
            border-radius: 16px;
            box-shadow: 0 7px 25px rgba(0, 0, 0, 0.08);
            max-width: 720px;
            margin: 0 auto 20px;
        }

        .detailCard h3 {
            color: #9333ea;
            font-weight: 600;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .detailCard h3 ion-icon {
            font-size: 1.25rem;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 10px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
            font-size: 0.92rem;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-row .label {
            color: var(--black2);
            font-weight: 500;
        }

        .detail-row .value {
            color: var(--black1);
            text-align: right;
            font-weight: 500;
            word-break: break-word;
        }

        .doc-item {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #faf5ff;
            border: 1px solid #ede9fe;
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 10px;
        }

        .doc-item .doc-icon {
            font-size: 1.6rem;
            color: #9333ea;
            display: flex;
        }

        .doc-item .doc-thumb {
            width: 44px;
            height: 44px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid #ddd;
        }

        .doc-item .doc-meta {
            flex: 1;
        }

        .doc-item .doc-meta .doc-name {
            font-weight: 500;
            color: var(--black1);
            font-size: 0.92rem;
        }

        .doc-item .doc-meta .doc-label {
            font-size: 0.78rem;
            color: var(--black2);
        }

        .doc-item .btn-view {
            background: #9333ea;
            color: #fff;
            text-decoration: none;
            padding: 7px 12px;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .doc-item .btn-view:hover {
            background: #7e22ce;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            color: var(--black2);
            margin-bottom: 6px;
            font-weight: 500;
        }

        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #dcdce6;
            border-radius: 10px;
            font-size: 0.9rem;
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s;
            background: #fff;
            box-sizing: border-box;
        }

        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #9333ea;
            box-shadow: 0 0 0 3px rgba(147, 51, 234, 0.12);
        }

        .btn-submit {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #9333ea;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 500;
            font-family: inherit;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-submit:hover {
            background: #7e22ce;
        }

        .riwayat-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 12px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
        }

        .riwayat-item:last-child {
            border-bottom: none;
        }

        .riwayat-item .riwayat-meta {
            flex: 1;
        }

        .riwayat-item .riwayat-meta .who {
            font-size: 0.82rem;
            color: var(--black2);
            margin-top: 3px;
        }

        .riwayat-item .riwayat-meta .note {
            font-size: 0.85rem;
            color: var(--black1);
            margin-top: 4px;
            background: var(--gray);
            border-radius: 8px;
            padding: 8px 12px;
        }
    </style>

    <div class="welcome">
        <div>
            <h2>Detail Pengajuan</h2>
            <p>{{ $pengajuanSurat->nomor_pengajuan }}</p>
        </div>
        <ion-icon class="welcome-icon" name="document-text-outline"></ion-icon>
    </div>

    <div class="detailCard">

        <h3>
            <ion-icon name="information-circle-outline"></ion-icon>
            Informasi Pengajuan
        </h3>

        <div class="detail-row">
            <span class="label">No. Pengajuan</span>
            <span class="value">{{ $pengajuanSurat->nomor_pengajuan }}</span>
        </div>

        <div class="detail-row">
            <span class="label">Mahasiswa</span>
            <span class="value">{{ $pengajuanSurat->mahasiswa->nama ?? '-' }}</span>
        </div>

        <div class="detail-row">
            <span class="label">NIM</span>
            <span class="value">{{ $pengajuanSurat->mahasiswa->nim ?? '-' }}</span>
        </div>

        <div class="detail-row">
            <span class="label">Jenis Surat</span>
            <span class="value">{{ $pengajuanSurat->kategoriSurat->nama ?? '-' }}</span>
        </div>

        @if ($pengajuanSurat->catatan)
            <div class="detail-row">
                <span class="label">Keterangan</span>
                <span class="value">{{ $pengajuanSurat->catatan }}</span>
            </div>
        @endif

        <div class="detail-row">
            <span class="label">Tanggal Pengajuan</span>
            <span class="value">{{ $pengajuanSurat->tanggal_pengajuan->format('d M Y') }}</span>
        </div>

        <div class="detail-row">
            <span class="label">Status</span>
            <span class="value">
                <x-status-badge :status="$pengajuanSurat->status" />
            </span>
        </div>

    </div>

    <div class="detailCard">

        <h3>
            <ion-icon name="documents-outline"></ion-icon>
            Dokumen Pendukung
        </h3>

        @forelse ($pengajuanSurat->dokumenPengajuans as $dokumen)
            <div class="doc-item">
                @if (Str::startsWith($dokumen->path_file, 'dokumen/') && in_array(strtolower(pathinfo($dokumen->nama_file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png']))
                    <img class="doc-thumb" src="{{ Storage::url($dokumen->path_file) }}" alt="Dokumen">
                @else
                    <div class="doc-icon">
                        <ion-icon name="document-outline"></ion-icon>
                    </div>
                @endif

                <div class="doc-meta">
                    <div class="doc-name">{{ $dokumen->persyaratanSurat->nama ?? 'Dokumen' }}</div>
                    <div class="doc-label">{{ $dokumen->nama_file }}</div>
                </div>

                <a class="btn-view" href="{{ Storage::url($dokumen->path_file) }}" target="_blank">
                    <ion-icon name="eye-outline"></ion-icon>
                    Lihat
                </a>
            </div>
        @empty
            <div class="doc-item">
                <div class="doc-icon">
                    <ion-icon name="information-circle-outline"></ion-icon>
                </div>
                <div class="doc-meta">
                    <div class="doc-name">Belum ada dokumen terlampir</div>
                </div>
            </div>
        @endforelse

    </div>

    @if (!in_array($pengajuanSurat->status, ['selesai', 'ditolak', 'dibatalkan']))
        <div class="detailCard">

            <h3>
                <ion-icon name="create-outline"></ion-icon>
                Proses Pengajuan
            </h3>

            <form method="POST" action="{{ route('admin.pengajuan-surat.update', $pengajuanSurat) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="status">Ubah Status</label>
                    <select name="status" id="status" required>
                        @foreach (['menunggu', 'diterima', 'diproses', 'ditolak', 'selesai'] as $status)
                            <option value="{{ $status }}" @selected($pengajuanSurat->status === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="catatan_admin">Catatan untuk Mahasiswa</label>
                    <textarea name="catatan_admin" id="catatan_admin" rows="3"
                        placeholder="Contoh: dokumen tidak lengkap, diproses, sudah diterbitkan, dll."
                        maxlength="1000">{{ $pengajuanSurat->catatan_admin }}</textarea>
                </div>

                <div class="form-group">
                    <label for="file_surat">Surat Lampiran (PDF/DOC, maks 10MB)</label>
                    @if ($pengajuanSurat->file_surat)
                        <div style="display:flex; align-items:center; gap:10px; padding:10px 14px; background:#ecfdf5; border:1px solid #a7f3d0; border-radius:10px; margin-bottom:10px;">
                            <ion-icon name="document-text-outline" style="color:#059669; font-size:1.2rem;"></ion-icon>
                            <span style="flex:1; font-size:0.85rem; font-weight:500; color:#065f46;">{{ basename($pengajuanSurat->file_surat) }}</span>
                            <a href="{{ asset('storage/' . $pengajuanSurat->file_surat) }}" target="_blank"
                                style="font-size:0.78rem; color:#059669; text-decoration:none; font-weight:500;">
                                <ion-icon name="eye-outline" style="vertical-align:middle;"></ion-icon> Lihat
                            </a>
                        </div>
                    @endif
                    <input type="file" name="file_surat" id="file_surat" accept=".pdf,.doc,.docx"
                        style="width:100%; padding:10px 14px; border:1px solid #dcdce6; border-radius:10px; background:#fff; font-size:0.9rem; font-family:inherit; box-sizing:border-box;">
                </div>

                <button type="submit" class="btn-submit">
                    <ion-icon name="checkmark-outline"></ion-icon>
                    Simpan Status
                </button>
            </form>

        </div>
    @endif

    @if ($pengajuanSurat->file_surat && in_array($pengajuanSurat->status, ['selesai', 'ditolak', 'dibatalkan']))
        <div class="detailCard">
            <h3>
                <ion-icon name="send-outline"></ion-icon>
                Surat Lampiran
            </h3>
            <div class="doc-item">
                <div class="doc-icon">
                    <ion-icon name="document-text-outline"></ion-icon>
                </div>
                <div class="doc-meta">
                    <div class="doc-name">{{ basename($pengajuanSurat->file_surat) }}</div>
                    <div class="doc-label">Surat yang telah dikirim</div>
                </div>
                <a class="btn-view" href="{{ asset('storage/' . $pengajuanSurat->file_surat) }}" target="_blank">
                    <ion-icon name="eye-outline"></ion-icon>
                    Lihat
                </a>
            </div>
        </div>
    @endif

    <div class="detailCard">

        <h3>
            <ion-icon name="time-outline"></ion-icon>
            Riwayat Status
        </h3>

        @forelse ($pengajuanSurat->riwayatStatus->sortByDesc('created_at') as $riwayat)
            <div class="riwayat-item">
                <x-status-badge :status="$riwayat->status" />
                <div class="riwayat-meta">
                    @if ($riwayat->catatan)
                        <div class="note">{{ $riwayat->catatan }}</div>
                    @endif
                    <div class="who">
                        {{ $riwayat->updatedBy->name ?? 'Admin' }}
                        &middot; {{ $riwayat->created_at->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
        @empty
            <div class="riwayat-item">
                <div class="riwayat-meta">
                    <div class="who">Belum ada riwayat status dari admin.</div>
                </div>
            </div>
        @endforelse

    </div>

    <div style="display:flex; justify-content:center; margin-bottom:20px;">
        <a href="{{ route('admin.pengajuan-surat.index') }}"
            style="display:inline-flex; align-items:center; gap:6px; color:#9333ea; text-decoration:none; font-weight:500;">
            <ion-icon name="arrow-back-outline"></ion-icon>
            Kembali ke Daftar Pengajuan
        </a>
    </div>

</x-dashboard-layout>