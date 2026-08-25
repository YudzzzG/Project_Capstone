<x-dashboard-layout title="Pengajuan Saya">
    <style>
        .pengajuan-cards { display: flex; flex-direction: column; gap: 14px; }
        .pengajuan-card {
            display: flex;
            align-items: stretch;
            background: #fff;
            border: 1px solid #f3e8ff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
            transition: box-shadow 0.2s, transform 0.15s;
        }
        .pengajuan-card:hover {
            box-shadow: 0 4px 20px rgba(147,51,234,0.12);
            transform: translateY(-1px);
        }
        .pengajuan-card .card-status-bar {
            width: 5px;
            flex-shrink: 0;
        }
        .card-status-bar.menunggu { background: #f59e0b; }
        .card-status-bar.diproses { background: #3b82f6; }
        .card-status-bar.diterima { background: #10b981; }
        .card-status-bar.selesai { background: #22c55e; }
        .card-status-bar.ditolak { background: #ef4444; }
        .card-status-bar.dibatalkan { background: #9ca3af; }
        .pengajuan-card .card-body {
            flex: 1;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .card-icon {
            width: 44px; height: 44px;
            border-radius: 12px;
            background: #f5f3ff;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .card-icon ion-icon { font-size: 1.3rem; color: #9333ea; }
        .card-info { flex: 1; min-width: 0; }
        .card-info .card-title {
            font-weight: 600;
            font-size: 0.92rem;
            color: #1e1b4b;
            margin: 0 0 2px;
        }
        .card-info .card-sub {
            font-size: 0.78rem;
            color: #9ca3af;
            margin: 0;
        }
        .card-info .card-sub span { margin-right: 10px; }
        .card-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
            flex-shrink: 0;
        }
        .card-right .card-date {
            font-size: 0.78rem;
            color: #9ca3af;
        }
        .btn-detail {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #9333ea;
            color: #fff;
            border: none;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 500;
            text-decoration: none;
            transition: background 0.2s;
        }
        .btn-detail:hover { background: #7e22ce; color: #fff; }
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #9ca3af;
        }
        .empty-state ion-icon { font-size: 3rem; color: #d8b4fe; display: block; margin-bottom: 10px; }
        .empty-state p { margin: 0; font-size: 0.95rem; }
        .empty-state a { color: #9333ea; font-weight: 500; text-decoration: none; }
    </style>

    <div class="welcome">
        <div>
            <h2>Pengajuan Saya</h2>
            <p>Daftar pengajuan surat yang telah kamu buat.</p>
        </div>
        <a href="{{ route('mahasiswa.pengajuan-surat.create') }}" class="btn btn-primary" style="display:inline-flex; align-items:center; gap:6px; background:#fff; color:#9333ea; border-radius:10px; padding:10px 20px; font-weight:600; text-decoration:none; position:relative; z-index:1;">
            <ion-icon name="add-outline" style="font-size:1.2rem;"></ion-icon>
            Ajukan Surat
        </a>
    </div>

    @if ($pengajuanSurats->isEmpty())
        <div class="detailCard" style="border:none; box-shadow:none; background:#fff;">
            <div class="empty-state">
                <ion-icon name="mail-outline"></ion-icon>
                <p>Belum ada pengajuan surat.</p>
                <a href="{{ route('mahasiswa.pengajuan-surat.create') }}" style="display:inline-block; margin-top:10px;">
                    <ion-icon name="add-circle-outline" style="vertical-align:middle; margin-right:3px;"></ion-icon>Ajukan sekarang
                </a>
            </div>
        </div>
    @else
        <div class="pengajuan-cards">
            @foreach ($pengajuanSurats as $item)
                <div class="pengajuan-card" data-search="{{ strtolower($item->nomor_pengajuan . ' ' . ($item->kategoriSurat->nama ?? '')) }}">
                    <div class="card-status-bar {{ $item->status }}"></div>
                    <div class="card-body">
                        <div class="card-icon">
                            <ion-icon name="document-text-outline"></ion-icon>
                        </div>
                        <div class="card-info">
                            <p class="card-title">{{ $item->nomor_pengajuan }}</p>
                            <p class="card-sub">
                                <span><ion-icon name="folder-outline" style="vertical-align:middle;"></ion-icon> {{ $item->kategoriSurat->nama ?? '-' }}</span>
                                <span><ion-icon name="calendar-outline" style="vertical-align:middle;"></ion-icon> {{ $item->tanggal_pengajuan->format('d M Y') }}</span>
                            </p>
                        </div>
                        <div class="card-right">
                            <x-status-badge :status="$item->status" />
                            <a href="{{ route('mahasiswa.pengajuan-surat.show', $item) }}" class="btn-detail">
                                <ion-icon name="eye-outline"></ion-icon> Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <script>
        (function() {
            var searchInput = document.getElementById('top-search');
            var cards = document.querySelectorAll('.pengajuan-card');

            if (searchInput && cards.length) {
                searchInput.placeholder = 'Cari nomor pengajuan atau kategori...';
                searchInput.addEventListener('input', function() {
                    var q = searchInput.value.toLowerCase().trim();
                    cards.forEach(function(card) {
                        var text = card.dataset.search || card.textContent.toLowerCase();
                        card.style.display = (!q || text.indexOf(q) !== -1) ? '' : 'none';
                    });
                });
            }
        })();
    </script>
</x-dashboard-layout>
