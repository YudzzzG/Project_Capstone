<x-dashboard-layout title="Kelola Mahasiswa">

    <style>
        .filter-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 16px 0 8px;
        }
        .filter-chips .chip {
            padding: 6px 14px;
            border-radius: 20px;
            border: 1px solid #dcdce6;
            background: #fff;
            color: #555;
            font-size: 0.8rem;
            font-family: inherit;
            cursor: pointer;
            transition: 0.2s;
        }
        .filter-chips .chip:hover {
            border-color: #9333ea;
            color: #9333ea;
        }
        .filter-chips .chip.active {
            background: #9333ea;
            border-color: #9333ea;
            color: #fff;
        }
        .mhs-row {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 20px;
            background: #fff;
            border: 1px solid #f3e8ff;
            border-radius: 12px;
            margin-bottom: 10px;
            transition: box-shadow 0.2s;
        }
        .mhs-row:hover {
            box-shadow: 0 2px 12px rgba(147,51,234,0.08);
        }
        .mhs-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #f5f3ff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .mhs-avatar ion-icon {
            font-size: 1.2rem;
            color: #9333ea;
        }
        .mhs-info {
            flex: 1;
            min-width: 0;
        }
        .mhs-name {
            font-weight: 600;
            font-size: 0.9rem;
            color: #1e1b4b;
            margin: 0;
        }
        .mhs-meta {
            font-size: 0.78rem;
            color: #9ca3af;
            margin: 2px 0 0;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        .mhs-meta span {
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }
        .mhs-prodi {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 0.72rem;
            font-weight: 600;
            white-space: nowrap;
        }
        .prodi-ti {
            background: #ede9fe;
            color: #7c3aed;
        }
        .prodi-si {
            background: #dbeafe;
            color: #2563eb;
        }
        .mhs-actions {
            display: flex;
            gap: 6px;
            flex-shrink: 0;
        }
        .btn-sm {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 500;
            font-family: inherit;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: 0.2s;
        }
        .btn-edit {
            background: #f5f3ff;
            color: #7c3aed;
        }
        .btn-edit:hover { background: #ede9fe; }
        .btn-reset {
            background: #fff7ed;
            color: #ea580c;
        }
        .btn-reset:hover { background: #ffedd5; }
        .btn-delete {
            background: #fef2f2;
            color: #dc2626;
        }
        .btn-delete:hover { background: #fee2e2; }
        .btn-primary-sm {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 600;
            font-family: inherit;
            text-decoration: none;
            background: linear-gradient(135deg, #9333ea, #a855f7);
            color: #fff;
            transition: 0.2s;
        }
        .btn-primary-sm:hover { box-shadow: 0 4px 12px rgba(147,51,234,0.3); }
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #9ca3af;
        }
        .empty-state ion-icon { font-size: 3rem; color: #d8b4fe; display: block; margin-bottom: 10px; }
        .empty-state p { margin: 0; font-size: 0.95rem; }
    </style>

    <div class="welcome">
        <div>
            <h2>Kelola Mahasiswa</h2>
            <p>Tambah, edit, dan kelola akun mahasiswa.</p>
        </div>
        <a href="{{ route('admin.mahasiswa.create') }}" class="btn-primary-sm" style="position:relative; z-index:1;">
            <ion-icon name="add-outline" style="font-size:1.1rem;"></ion-icon>
            Tambah Mahasiswa
        </a>
    </div>

    <div style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:6px;">
        <div style="flex:1; min-width:200px; background:#fff; border:1px solid #f3e8ff; border-radius:12px; padding:16px 20px; display:flex; align-items:center; gap:12px;">
            <div style="width:40px; height:40px; border-radius:10px; background:#f5f3ff; display:flex; align-items:center; justify-content:center;">
                <ion-icon name="people-outline" style="font-size:1.2rem; color:#9333ea;"></ion-icon>
            </div>
            <div>
                <div style="font-size:1.3rem; font-weight:700; color:#1e1b4b;">{{ $mahasiswas->count() }}</div>
                <div style="font-size:0.78rem; color:#9ca3af;">Total Mahasiswa</div>
            </div>
        </div>
        <div style="flex:1; min-width:200px; background:#fff; border:1px solid #f3e8ff; border-radius:12px; padding:16px 20px; display:flex; align-items:center; gap:12px;">
            <div style="width:40px; height:40px; border-radius:10px; background:#ede9fe; display:flex; align-items:center; justify-content:center;">
                <ion-icon name="hardware-chip-outline" style="font-size:1.2rem; color:#7c3aed;"></ion-icon>
            </div>
            <div>
                <div style="font-size:1.3rem; font-weight:700; color:#1e1b4b;">{{ $mahasiswas->where('prodi', 'Teknik Informatika')->count() }}</div>
                <div style="font-size:0.78rem; color:#9ca3af;">Teknik Informatika</div>
            </div>
        </div>
        <div style="flex:1; min-width:200px; background:#fff; border:1px solid #f3e8ff; border-radius:12px; padding:16px 20px; display:flex; align-items:center; gap:12px;">
            <div style="width:40px; height:40px; border-radius:10px; background:#dbeafe; display:flex; align-items:center; justify-content: center;">
                <ion-icon name="laptop-outline" style="font-size:1.2rem; color:#2563eb;"></ion-icon>
            </div>
            <div>
                <div style="font-size:1.3rem; font-weight:700; color:#1e1b4b;">{{ $mahasiswas->where('prodi', 'Sistem Informasi')->count() }}</div>
                <div style="font-size:0.78rem; color:#9ca3af;">Sistem Informasi</div>
            </div>
        </div>
    </div>

    <div class="filter-chips">
        <button type="button" class="chip active" data-filter="all">Semua</button>
        <button type="button" class="chip" data-filter="Teknik Informatika">Teknik Informatika</button>
        <button type="button" class="chip" data-filter="Sistem Informasi">Sistem Informasi</button>
    </div>

    @if ($mahasiswas->isEmpty())
        <div class="empty-state" style="background:#fff; border:1px solid #f3e8ff; border-radius:14px;">
            <ion-icon name="people-outline"></ion-icon>
            <p>Belum ada data mahasiswa.</p>
        </div>
    @else
        @foreach ($mahasiswas as $mhs)
            <div class="mhs-row" data-prodi="{{ $mhs->prodi }}" data-search="{{ strtolower($mhs->nim . ' ' . $mhs->nama . ' ' . $mhs->prodi) }}">
                <div class="mhs-avatar">
                    <ion-icon name="person-outline"></ion-icon>
                </div>
                <div class="mhs-info">
                    <p class="mhs-name">{{ $mhs->nama }}</p>
                    <div class="mhs-meta">
                        <span><ion-icon name="hash-outline"></ion-icon> {{ $mhs->nim }}</span>
                        <span><ion-icon name="calendar-outline"></ion-icon> Angkatan {{ $mhs->angkatan }}</span>
                        <span><ion-icon name="mail-outline"></ion-icon> {{ $mhs->user->email ?? '-' }}</span>
                    </div>
                </div>
                <span class="mhs-prodi {{ $mhs->prodi === 'Teknik Informatika' ? 'prodi-ti' : 'prodi-si' }}">
                    {{ $mhs->prodi }}
                </span>
                <div class="mhs-actions">
                    <a href="{{ route('admin.mahasiswa.edit', $mhs) }}" class="btn-sm btn-edit">
                        <ion-icon name="create-outline"></ion-icon> Edit
                    </a>
                    <form method="POST" action="{{ route('admin.mahasiswa.reset-password', $mhs) }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn-sm btn-reset" onclick="return confirm('Reset password {{ $mhs->nama }} ke default?')">
                            <ion-icon name="key-outline"></ion-icon> Reset PW
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.mahasiswa.destroy', $mhs) }}" style="margin:0;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-sm btn-delete" onclick="return confirm('Hapus akun {{ $mhs->nama }}?')">
                            <ion-icon name="trash-outline"></ion-icon>
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    @endif

    <script>
        (function() {
            var chips = document.querySelectorAll('.filter-chips .chip');
            var rows = document.querySelectorAll('.mhs-row');
            var searchInput = document.getElementById('top-search');

            function applyFilters() {
                var activeChip = document.querySelector('.filter-chips .chip.active');
                var filter = activeChip ? activeChip.dataset.filter : 'all';
                var q = searchInput ? searchInput.value.toLowerCase().trim() : '';

                rows.forEach(function(row) {
                    var prodiOk = filter === 'all' || row.dataset.prodi === filter;
                    var text = row.dataset.search || row.textContent.toLowerCase();
                    var textOk = !q || text.indexOf(q) !== -1;
                    row.style.display = (prodiOk && textOk) ? '' : 'none';
                });
            }

            chips.forEach(function(chip) {
                chip.addEventListener('click', function() {
                    chips.forEach(function(c) { c.classList.remove('active'); });
                    chip.classList.add('active');
                    applyFilters();
                });
            });

            if (searchInput) {
                searchInput.placeholder = 'Cari nama, NIM, prodi...';
                searchInput.addEventListener('input', applyFilters);
            }
        })();
    </script>

</x-dashboard-layout>
