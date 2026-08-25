<x-dashboard-layout title="Persyaratan Surat">
    <style>
        .persyaratan-cards { display: flex; flex-direction: column; gap: 12px; }
        .persyaratan-row {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #fff;
            border: 1px solid #f3e8ff;
            border-radius: 12px;
            padding: 16px 20px;
            transition: box-shadow 0.2s;
        }
        .persyaratan-row:hover { box-shadow: 0 2px 12px rgba(147,51,234,0.1); }
        .prs-icon {
            width: 44px; height: 44px;
            border-radius: 12px;
            background: #f5f3ff;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .prs-icon ion-icon { font-size: 1.3rem; color: #9333ea; }
        .prs-info { flex: 1; min-width: 0; }
        .prs-info .prs-name {
            font-weight: 600;
            font-size: 0.92rem;
            color: #1e1b4b;
            margin: 0 0 3px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .prs-info .prs-desc {
            font-size: 0.78rem;
            color: #9ca3af;
            margin: 0;
        }
        .prs-badge {
            display: inline-block;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            padding: 2px 8px;
            border-radius: 4px;
            letter-spacing: 0.03em;
        }
        .prs-badge.wajib { background: #fef3c7; color: #d97706; }
        .prs-badge.opsional { background: #f3f4f6; color: #6b7280; }
        .prs-kategori {
            font-size: 0.78rem;
            color: #6b7280;
            background: #f5f3ff;
            padding: 3px 10px;
            border-radius: 6px;
            white-space: nowrap;
        }
        .prs-actions {
            display: flex;
            gap: 6px;
            flex-shrink: 0;
        }
        .prs-actions .btn-edit {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 500;
            text-decoration: none;
            background: #f5f3ff;
            color: #9333ea;
            border: 1px solid #ede9fe;
            transition: 0.2s;
        }
        .prs-actions .btn-edit:hover { background: #9333ea; color: #fff; border-color: #9333ea; }
        .prs-actions .btn-delete {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 500;
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            cursor: pointer;
            transition: 0.2s;
        }
        .prs-actions .btn-delete:hover { background: #dc2626; color: #fff; border-color: #dc2626; }
    </style>

    <div class="welcome" style="background:linear-gradient(135deg, #9333ea 0%, #a855f7 50%, #c084fc 100%);">
        <div>
            <h2>Persyaratan Surat</h2>
            <p>Kelola persyaratan dokumen untuk setiap kategori surat.</p>
        </div>
        <a href="{{ route('admin.persyaratan-surat.create') }}" style="display:inline-flex; align-items:center; gap:6px; background:#fff; color:#9333ea; border-radius:10px; padding:10px 20px; font-weight:600; text-decoration:none;">
            <ion-icon name="add-outline" style="font-size:1.2rem;"></ion-icon>
            Tambah
        </a>
    </div>

    @if ($persyaratanSurats->isEmpty())
        <div style="text-align:center; padding:50px 20px; color:#9ca3af;">
            <ion-icon name="document-attachments-outline" style="font-size:3rem; opacity:0.4;"></ion-icon>
            <p style="margin-top:10px;">Belum ada persyaratan surat.</p>
        </div>
    @else
        <div class="persyaratan-cards">
            @foreach ($persyaratanSurats as $item)
                @php
                    $icon = 'document-outline';
                    $lowerNama = strtolower($item->nama);
                    if (str_contains($lowerNama, 'ktm') || str_contains($lowerNama, 'tanda mahasiswa')) {
                        $icon = 'card-outline';
                    } elseif (str_contains($lowerNama, 'proposal')) {
                        $icon = 'reader-outline';
                    } elseif (str_contains($lowerNama, 'magang') || str_contains($lowerNama, 'penerimaan')) {
                        $icon = 'business-outline';
                    } elseif (str_contains($lowerNama, 'transkrip') || str_contains($lowerNama, 'nilai')) {
                        $icon = 'school-outline';
                    } elseif (str_contains($lowerNama, 'surat') && str_contains($lowerNama, 'keterangan')) {
                        $icon = 'ribbon-outline';
                    } elseif (str_contains($lowerNama, 'akte') || str_contains($lowerNama, 'ktp') || str_contains($lowerNama, 'identitas')) {
                        $icon = 'finger-print-outline';
                    } elseif (str_contains($lowerNama, 'foto')) {
                        $icon = 'camera-outline';
                    } elseif (str_contains($lowerNama, 'pembayaran') || str_contains($lowerNama, 'bukti')) {
                        $icon = 'cash-outline';
                    }
                @endphp
                <div class="persyaratan-row">
                    <div class="prs-icon">
                        <ion-icon name="{{ $icon }}"></ion-icon>
                    </div>
                    <div class="prs-info">
                        <p class="prs-name">
                            {{ $item->nama }}
                            <span class="prs-badge {{ $item->wajib ? 'wajib' : 'opsional' }}">{{ $item->wajib ? 'Wajib' : 'Opsional' }}</span>
                        </p>
                        <p class="prs-desc">{{ $item->keterangan ?? '-' }}</p>
                    </div>
                    <div class="prs-kategori">
                        <ion-icon name="folder-outline" style="vertical-align:middle; margin-right:3px;"></ion-icon>
                        {{ $item->kategoriSurat->nama ?? '-' }}
                    </div>
                    <div class="prs-actions">
                        <a href="{{ route('admin.persyaratan-surat.edit', $item) }}" class="btn-edit">
                            <ion-icon name="create-outline"></ion-icon> Edit
                        </a>
                        <form action="{{ route('admin.persyaratan-surat.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus persyaratan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-delete">
                                <ion-icon name="trash-outline"></ion-icon> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-dashboard-layout>
