<x-dashboard-layout title="Detail Pengajuan">
    <style>
        .welcome {
            background: linear-gradient(135deg, #9333ea 0%, #7e22ce 100%);
            border-radius: 16px;
            padding: 28px 32px;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
        }
        .welcome h2 { margin: 0 0 4px; font-size: 1.4rem; font-weight: 700; }
        .welcome p { margin: 0; opacity: 0.85; font-size: 0.9rem; }
        .detailCard {
            background: #fff;
            border-radius: 14px;
            border: 1px solid #f3e8ff;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            overflow: hidden;
        }
        .detailCard .cardHeader {
            padding: 16px 20px;
            border-bottom: 1px solid #f3e8ff;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .detailCard .cardHeader h2 {
            margin: 0;
            font-size: 1rem;
            font-weight: 600;
            color: #1e1b4b;
        }
        .detailCard .cardHeader ion-icon { color: #9333ea; font-size: 1.2rem; }
        .detail-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }
        .detail-item {
            padding: 14px 20px;
            border-bottom: 1px solid #f8f5ff;
        }
        .detail-item:nth-child(odd) { border-right: 1px solid #f8f5ff; }
        .detail-item .detail-label {
            font-size: 0.75rem;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .detail-item .detail-label ion-icon { color: #9333ea; font-size: 0.85rem; }
        .detail-item .detail-value { font-size: 0.95rem; font-weight: 500; color: #1e1b4b; }
        .doc-list { padding: 12px 16px; }
        .doc-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            background: #faf5ff;
            border: 1px solid #ede9fe;
            border-radius: 10px;
            margin-bottom: 10px;
            transition: box-shadow 0.2s;
        }
        .doc-item:last-child { margin-bottom: 0; }
        .doc-item:hover { box-shadow: 0 2px 10px rgba(147,51,234,0.1); }
        .doc-icon {
            width: 44px; height: 44px;
            border-radius: 10px;
            background: #f3e8ff;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .doc-icon ion-icon { font-size: 1.4rem; color: #9333ea; }
        .doc-thumb {
            width: 44px; height: 44px;
            border-radius: 10px;
            object-fit: cover;
            flex-shrink: 0;
        }
        .doc-meta { flex: 1; min-width: 0; }
        .doc-name { font-size: 0.9rem; font-weight: 600; color: #1e1b4b; margin: 0 0 2px; }
        .doc-label { font-size: 0.78rem; color: #9ca3af; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .doc-ext {
            display: inline-block;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            padding: 2px 6px;
            border-radius: 4px;
            margin-left: 6px;
            vertical-align: middle;
        }
        .ext-pdf { background: #fee2e2; color: #dc2626; }
        .ext-img { background: #dbeafe; color: #2563eb; }
        .ext-doc { background: #d1fae5; color: #059669; }
        .btn-view {
            background: #9333ea;
            color: #fff; border: none;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            flex-shrink: 0;
            transition: background 0.2s;
        }
        .btn-view:hover { background: #7e22ce; color: #fff; }
        .empty-state {
            text-align: center;
            padding: 30px 20px;
            color: #9ca3af;
        }
        .empty-state ion-icon { font-size: 2.4rem; color: #d8b4fe; display: block; margin-bottom: 8px; }
        .empty-state p { margin: 0; font-size: 0.9rem; }
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255,255,255,0.2);
            color: #fff;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 500;
            font-size: 0.9rem;
            text-decoration: none;
            transition: background 0.2s;
        }
        .btn-back:hover { background: rgba(255,255,255,0.3); color: #fff; }
        .btn-cancel {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fee2e2;
            color: #b91c1c;
            border: none;
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 500;
            font-family: inherit;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-cancel:hover { background: #b91c1c; color: #fff; }
        .riwayat-list { padding: 4px 20px 16px; }
        .riwayat-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 14px 0;
            border-bottom: 1px solid #f8f5ff;
        }
        .riwayat-item:last-child { border-bottom: none; }
        .riwayat-dot {
            width: 10px; height: 10px;
            border-radius: 50%;
            margin-top: 5px;
            flex-shrink: 0;
        }
        .riwayat-dot.menunggu { background: #f59e0b; }
        .riwayat-dot.diproses { background: #3b82f6; }
        .riwayat-dot.diterima { background: #10b981; }
        .riwayat-dot.selesai { background: #22c55e; }
        .riwayat-dot.ditolak { background: #ef4444; }
        .riwayat-dot.dibatalkan { background: #9ca3af; }
        .riwayat-body { flex: 1; }
        .riwayat-body .riwayat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 4px;
        }
        .riwayat-body .riwayat-status { font-weight: 600; font-size: 0.88rem; color: #1e1b4b; }
        .riwayat-body .riwayat-date { font-size: 0.78rem; color: #9ca3af; }
        .riwayat-body .riwayat-note {
            font-size: 0.85rem;
            color: #6b7280;
            background: #faf5ff;
            border-radius: 8px;
            padding: 8px 12px;
            margin-top: 6px;
        }
        .riwayat-body .riwayat-who {
            font-size: 0.78rem;
            color: #9ca3af;
            margin-top: 4px;
        }
    </style>

    <div class="welcome">
        <div>
            <h2><ion-icon name="document-text-outline" style="font-size:1.4rem;"></ion-icon> Detail Pengajuan</h2>
            <p>{{ $pengajuanSurat->nomor_pengajuan }}</p>
        </div>
        <a href="{{ route('mahasiswa.pengajuan-surat.index') }}" class="btn-back">
            <ion-icon name="arrow-back-outline" style="font-size:1.1rem;"></ion-icon>
            Kembali
        </a>
    </div>

    <div class="detailCard">
        <div class="cardHeader">
            <ion-icon name="information-circle-outline"></ion-icon>
            <h2>Informasi Pengajuan</h2>
        </div>
        <div class="detail-row">
            <div class="detail-item">
                <div class="detail-label"><ion-icon name="hash-outline"></ion-icon> No. Pengajuan</div>
                <div class="detail-value">{{ $pengajuanSurat->nomor_pengajuan }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label"><ion-icon name="folder-outline"></ion-icon> Jenis Surat</div>
                <div class="detail-value">{{ $pengajuanSurat->kategoriSurat->nama ?? '-' }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label"><ion-icon name="calendar-outline"></ion-icon> Tanggal</div>
                <div class="detail-value">{{ $pengajuanSurat->tanggal_pengajuan->format('d M Y') }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label"><ion-icon name="flag-outline"></ion-icon> Status</div>
                <div class="detail-value"><x-status-badge :status="$pengajuanSurat->status" /></div>
            </div>
            @if ($pengajuanSurat->catatan)
            <div class="detail-item">
                <div class="detail-label"><ion-icon name="chatbubble-outline"></ion-icon> Keterangan</div>
                <div class="detail-value">{{ $pengajuanSurat->catatan }}</div>
            </div>
            @endif
            @if ($pengajuanSurat->catatan_admin)
            <div class="detail-item">
                <div class="detail-label"><ion-icon name="chatbubbles-outline"></ion-icon> Catatan Admin</div>
                <div class="detail-value">{{ $pengajuanSurat->catatan_admin }}</div>
            </div>
            @endif
        </div>
    </div>

    <div class="detailCard">
        <div class="cardHeader">
            <ion-icon name="documents-outline"></ion-icon>
            <h2>Dokumen Pendukung</h2>
        </div>
        <div class="doc-list">
            @forelse ($pengajuanSurat->dokumenPengajuans as $dokumen)
                @php
                    $ext = strtolower(pathinfo($dokumen->nama_file, PATHINFO_EXTENSION));
                    $imageExts = ['jpg','jpeg','png','gif','webp'];
                    $isImage = in_array($ext, $imageExts);
                    $extClass = 'ext-doc';
                    if ($ext === 'pdf') $extClass = 'ext-pdf';
                    elseif ($isImage) $extClass = 'ext-img';
                @endphp
                <div class="doc-item">
                    @if ($isImage)
                        <img src="{{ asset('storage/' . $dokumen->path_file) }}" alt="{{ $dokumen->nama_file }}" class="doc-thumb" style="width:44px;height:44px;border-radius:10px;object-fit:cover;border:1px solid #ede9fe;flex-shrink:0;">
                    @else
                        <div class="doc-icon">
                            <ion-icon name="{{ $ext === 'pdf' ? 'document-text-outline' : 'document-outline' }}"></ion-icon>
                        </div>
                    @endif
                    <div class="doc-meta">
                        <p class="doc-name">
                            {{ $dokumen->persyaratanSurat->nama ?? 'Dokumen' }}
                            <span class="doc-ext {{ $extClass }}">{{ $ext }}</span>
                        </p>
                        <p class="doc-label">{{ $dokumen->nama_file }}</p>
                    </div>
                    <a href="{{ asset('storage/' . $dokumen->path_file) }}" target="_blank" class="btn-view">
                        <ion-icon name="eye-outline"></ion-icon> Lihat
                    </a>
                </div>
            @empty
                <div class="empty-state">
                    <ion-icon name="document-attach-outline"></ion-icon>
                    <p>Belum ada dokumen terlampir</p>
                </div>
            @endforelse
        </div>
    </div>

    @if ($pengajuanSurat->file_surat)
        <div class="detailCard">
            <div class="cardHeader">
                <ion-icon name="send-outline"></ion-icon>
                <h2>Surat Keluar</h2>
            </div>
            <div class="doc-list">
                @php
                    $extSurat = strtolower(pathinfo($pengajuanSurat->file_surat, PATHINFO_EXTENSION));
                    $extClassSurat = 'ext-doc';
                    if ($extSurat === 'pdf') $extClassSurat = 'ext-pdf';
                    elseif (in_array($extSurat, ['jpg','jpeg','png'])) $extClassSurat = 'ext-img';
                @endphp
                <div class="doc-item" style="background:#ecfdf5; border-color:#a7f3d0;">
                    <div class="doc-icon" style="background:#d1fae5;">
                        <ion-icon name="document-text-outline" style="color:#059669;"></ion-icon>
                    </div>
                    <div class="doc-meta">
                        <p class="doc-name" style="color:#065f46;">
                            Surat {{ $pengajuanSurat->kategoriSurat->nama ?? 'Surat' }}
                            <span class="doc-ext {{ $extClassSurat }}">{{ $extSurat }}</span>
                        </p>
                        <p class="doc-label">Dikirim oleh admin</p>
                    </div>
                    <a href="{{ asset('storage/' . $pengajuanSurat->file_surat) }}" target="_blank" class="btn-view" style="background:#059669;">
                        <ion-icon name="download-outline"></ion-icon> Unduh
                    </a>
                </div>
            </div>
        </div>
    @endif

    <div class="detailCard">
        <div class="cardHeader">
            <ion-icon name="time-outline"></ion-icon>
            <h2>Riwayat Status</h2>
        </div>
        <div class="riwayat-list">
            @forelse ($pengajuanSurat->riwayatStatus->sortByDesc('created_at') as $riwayat)
                <div class="riwayat-item">
                    <div class="riwayat-dot {{ $riwayat->status }}"></div>
                    <div class="riwayat-body">
                        <div class="riwayat-top">
                            <span class="riwayat-status">{{ ucfirst($riwayat->status) }}</span>
                            <span class="riwayat-date">{{ $riwayat->created_at->format('d M Y H:i') }}</span>
                        </div>
                        @if ($riwayat->catatan)
                            <div class="riwayat-note">{{ $riwayat->catatan }}</div>
                        @endif
                        <div class="riwayat-who">{{ $riwayat->updatedBy->name ?? 'Admin' }}</div>
                    </div>
                </div>
            @empty
                <div class="empty-state" style="padding:20px;">
                    <ion-icon name="time-outline"></ion-icon>
                    <p>Belum ada riwayat status.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; margin-bottom:20px;">
        <a href="{{ route('mahasiswa.pengajuan-surat.index') }}" class="btn-back" style="background:transparent; color:#9333ea;">
            <ion-icon name="arrow-back-outline"></ion-icon>
            Kembali ke Daftar Pengajuan
        </a>

        @if (in_array($pengajuanSurat->status, ['menunggu', 'diterima']))
            <form method="POST" action="{{ route('mahasiswa.pengajuan-surat.cancel', $pengajuanSurat) }}" class="cancel-form">
                @csrf
                <button type="submit" class="btn-cancel">
                    <ion-icon name="close-outline"></ion-icon>
                    Batalkan Pengajuan
                </button>
            </form>
        @endif
    </div>

    <script>
        document.querySelectorAll('.cancel-form').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                if (!confirm('Yakin ingin membatalkan pengajuan ini?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
</x-dashboard-layout>
