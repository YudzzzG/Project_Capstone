<x-dashboard-layout title="Kategori Surat">
    <style>
        .kategori-cards { display: flex; flex-direction: column; gap: 12px; }
        .kategori-row {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #fff;
            border: 1px solid #f3e8ff;
            border-radius: 12px;
            padding: 16px 20px;
            transition: box-shadow 0.2s;
        }
        .kategori-row:hover { box-shadow: 0 2px 12px rgba(147,51,234,0.1); }
        .kat-icon {
            width: 48px; height: 48px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            font-size: 1.4rem;
        }
        .kat-icon.aktif { background: #ecfdf5; color: #10b981; }
        .kat-icon.nonaktif { background: #fef2f2; color: #ef4444; }
        .kat-info { flex: 1; min-width: 0; }
        .kat-info .kat-name {
            font-weight: 600;
            font-size: 0.95rem;
            color: #1e1b4b;
            margin: 0 0 3px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .kat-info .kat-desc {
            font-size: 0.8rem;
            color: #9ca3af;
            margin: 0;
            line-height: 1.4;
        }
        .kat-badge {
            display: inline-block;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            padding: 3px 10px;
            border-radius: 6px;
            letter-spacing: 0.03em;
        }
        .kat-badge.aktif { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
        .kat-badge.nonaktif { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .kat-actions {
            display: flex;
            gap: 6px;
            flex-shrink: 0;
        }
        .kat-actions .btn-edit {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 500;
            text-decoration: none;
            background: #f5f3ff;
            color: #9333ea;
            border: 1px solid #ede9fe;
            transition: 0.2s;
        }
        .kat-actions .btn-edit:hover { background: #9333ea; color: #fff; border-color: #9333ea; }
        .kat-actions .btn-delete {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 500;
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            cursor: pointer;
            transition: 0.2s;
        }
        .kat-actions .btn-delete:hover { background: #dc2626; color: #fff; border-color: #dc2626; }
    </style>

    <div class="welcome">
        <div>
            <h2>Kategori Surat</h2>
            <p>Kelola daftar kategori surat yang tersedia.</p>
        </div>
        <a href="{{ route('admin.kategori-surat.create') }}" style="display:inline-flex; align-items:center; gap:6px; background:#fff; color:#9333ea; border-radius:10px; padding:10px 20px; font-weight:600; text-decoration:none; position:relative; z-index:1;">
            <ion-icon name="add-outline" style="font-size:1.2rem;"></ion-icon>
            Tambah
        </a>
    </div>

    @if ($kategoriSurats->isEmpty())
        <div style="text-align:center; padding:50px 20px; color:#9ca3af;">
            <ion-icon name="folder-open-outline" style="font-size:3rem; opacity:0.4;"></ion-icon>
            <p style="margin-top:10px;">Belum ada kategori surat.</p>
        </div>
    @else
        <div class="kategori-cards">
            @foreach ($kategoriSurats as $item)
                @php
                    $isActive = $item->status === 'aktif';
                    $icon = 'folder-outline';
                    $lowerNama = strtolower($item->nama);
                    if (str_contains($lowerNama, 'keterangan')) {
                        $icon = 'ribbon-outline';
                    } elseif (str_contains($lowerNama, 'penelitian')) {
                        $icon = 'flask-outline';
                    } elseif (str_contains($lowerNama, 'magang')) {
                        $icon = 'business-outline';
                    } elseif (str_contains($lowerNama, 'lainnya')) {
                        $icon = 'ellipsis-horizontal-outline';
                    }
                @endphp
                <div class="kategori-row">
                    <div class="kat-icon {{ $isActive ? 'aktif' : 'nonaktif' }}">
                        <ion-icon name="{{ $icon }}"></ion-icon>
                    </div>
                    <div class="kat-info">
                        <p class="kat-name">
                            {{ $item->nama }}
                            <span class="kat-badge {{ $isActive ? 'aktif' : 'nonaktif' }}">{{ $isActive ? 'Aktif' : 'Nonaktif' }}</span>
                        </p>
                        <p class="kat-desc">{{ $item->deskripsi ?? 'Tidak ada deskripsi' }}</p>
                    </div>
                    <div class="kat-actions">
                        <a href="{{ route('admin.kategori-surat.edit', $item) }}" class="btn-edit">
                            <ion-icon name="create-outline"></ion-icon> Edit
                        </a>
                        <form action="{{ route('admin.kategori-surat.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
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
