<x-dashboard-layout title="Format Surat">
    <style>
        .format-cards { display: flex; flex-direction: column; gap: 12px; }
        .format-row {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #fff;
            border: 1px solid #f3e8ff;
            border-radius: 12px;
            padding: 16px 20px;
            transition: box-shadow 0.2s;
        }
        .format-row:hover { box-shadow: 0 2px 12px rgba(147,51,234,0.1); }
        .fmt-icon {
            width: 48px; height: 48px;
            border-radius: 14px;
            background: #f5f3ff;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .fmt-icon ion-icon { font-size: 1.4rem; color: #9333ea; }
        .fmt-info { flex: 1; min-width: 0; }
        .fmt-info .fmt-name {
            font-weight: 600;
            font-size: 0.95rem;
            color: #1e1b4b;
            margin: 0 0 3px;
        }
        .fmt-info .fmt-meta {
            font-size: 0.8rem;
            color: #9ca3af;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .fmt-info .fmt-meta ion-icon { font-size: 0.85rem; vertical-align: middle; }
        .fmt-file {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f5f3ff;
            color: #7c3aed;
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 0.78rem;
            font-weight: 500;
            border: 1px solid #ede9fe;
        }
        .fmt-file ion-icon { font-size: 0.9rem; }
        .fmt-actions {
            display: flex;
            gap: 6px;
            flex-shrink: 0;
        }
        .fmt-actions .btn-edit {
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
        .fmt-actions .btn-edit:hover { background: #9333ea; color: #fff; border-color: #9333ea; }
        .fmt-actions .btn-delete {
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
        .fmt-actions .btn-delete:hover { background: #dc2626; color: #fff; border-color: #dc2626; }
    </style>

    <div class="welcome">
        <div>
            <h2>Format Surat</h2>
            <p>Kelola template format surat untuk setiap kategori.</p>
        </div>
        <a href="{{ route('admin.format-surat.create') }}" style="display:inline-flex; align-items:center; gap:6px; background:#fff; color:#9333ea; border-radius:10px; padding:10px 20px; font-weight:600; text-decoration:none; position:relative; z-index:1;">
            <ion-icon name="add-outline" style="font-size:1.2rem;"></ion-icon>
            Tambah
        </a>
    </div>

    @if ($formatSurats->isEmpty())
        <div style="text-align:center; padding:50px 20px; color:#9ca3af;">
            <ion-icon name="copy-outline" style="font-size:3rem; opacity:0.4;"></ion-icon>
            <p style="margin-top:10px;">Belum ada format surat.</p>
        </div>
    @else
        <div class="format-cards">
            @foreach ($formatSurats as $item)
                    @php
                    $lowerNama = strtolower($item->nama);
                    $icon = 'document-text-outline';
                    if (str_contains($lowerNama, 'keterangan')) {
                        $icon = 'ribbon-outline';
                    } elseif (str_contains($lowerNama, 'penelitian')) {
                        $icon = 'flask-outline';
                    } elseif (str_contains($lowerNama, 'magang')) {
                        $icon = 'business-outline';
                    } elseif (str_contains($lowerNama, 'lainnya')) {
                        $icon = 'ellipsis-horizontal-outline';
                    }
                    $ext = $item->file_template ? strtolower(pathinfo($item->file_template, PATHINFO_EXTENSION)) : '';
                @endphp
                <div class="format-row">
                    <div class="fmt-icon">
                        <ion-icon name="{{ $icon }}"></ion-icon>
                    </div>
                    <div class="fmt-info">
                        <p class="fmt-name">{{ $item->nama_format }}</p>
                        <p class="fmt-meta">
                            <ion-icon name="folder-outline"></ion-icon> {{ $item->kategoriSurat->nama ?? '-' }}
                        </p>
                    </div>
                    @if ($item->file_template)
                        <a href="{{ asset('storage/' . $item->file_template) }}" target="_blank" class="fmt-file" style="text-decoration:none;">
                            <ion-icon name="document-outline"></ion-icon>
                            {{ strtoupper($ext) }}
                        </a>
                    @else
                        <span class="fmt-file" style="background:#fef2f2; color:#dc2626; border-color:#fecaca;">
                            <ion-icon name="alert-circle-outline"></ion-icon>
                            Tidak ada file
                        </span>
                    @endif
                    <div class="fmt-actions">
                        <a href="{{ route('admin.format-surat.edit', $item) }}" class="btn-edit">
                            <ion-icon name="create-outline"></ion-icon> Edit
                        </a>
                        <form action="{{ route('admin.format-surat.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus format ini?')">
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
