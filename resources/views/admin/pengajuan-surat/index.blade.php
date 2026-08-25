<x-dashboard-layout title="Pengajuan Surat">

    @php
        $total = $pengajuanSurats->count();
        $menunggu = $pengajuanSurats->where('status', 'menunggu')->count();
        $diproses = $pengajuanSurats->where('status', 'diproses')->count();
        $diterima = $pengajuanSurats->where('status', 'diterima')->count();
        $selesai = $pengajuanSurats->where('status', 'selesai')->count();
        $ditolak = $pengajuanSurats->where('status', 'ditolak')->count();
        $dibatalkan = $pengajuanSurats->where('status', 'dibatalkan')->count();
    @endphp

    <style>
        .details {
            grid-template-columns: 1fr;
        }

        .details .recentOrders {
            min-height: auto;
        }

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

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.78rem;
            font-weight: 500;
            font-family: inherit;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: 0.2s;
            background: #9333ea;
            color: #fff;
        }

        .btn-action:hover {
            background: #7e22ce;
        }

        .jenis-cell .ket {
            font-size: 0.8rem;
            color: var(--black2);
        }
    </style>

    <div class="welcome">
        <div>
            <h2>Pengajuan Surat</h2>
            <p>Tinjau dan proses seluruh pengajuan surat dari mahasiswa.</p>
        </div>
        <ion-icon class="welcome-icon" name="mail-outline"></ion-icon>
    </div>

    <div class="cardBox">

        <div class="card">
            <div>
                <div class="numbers">{{ $total }}</div>
                <div class="cardName">Total</div>
            </div>
            <div class="iconBx">
                <ion-icon name="documents-outline"></ion-icon>
            </div>
        </div>

        <div class="card">
            <div>
                <div class="numbers">{{ $menunggu }}</div>
                <div class="cardName">Menunggu</div>
            </div>
            <div class="iconBx">
                <ion-icon name="time-outline"></ion-icon>
            </div>
        </div>

        <div class="card">
            <div>
                <div class="numbers">{{ $diproses }}</div>
                <div class="cardName">Diproses</div>
            </div>
            <div class="iconBx">
                <ion-icon name="cog-outline"></ion-icon>
            </div>
        </div>

        <div class="card">
            <div>
                <div class="numbers">{{ $diterima }}</div>
                <div class="cardName">Diterima</div>
            </div>
            <div class="iconBx">
                <ion-icon name="checkmark-done-outline"></ion-icon>
            </div>
        </div>

        <div class="card">
            <div>
                <div class="numbers">{{ $selesai }}</div>
                <div class="cardName">Selesai</div>
            </div>
            <div class="iconBx">
                <ion-icon name="checkmark-circle-outline"></ion-icon>
            </div>
        </div>

        <div class="card">
            <div>
                <div class="numbers">{{ $ditolak + $dibatalkan }}</div>
                <div class="cardName">Ditolak / Dibatalkan</div>
            </div>
            <div class="iconBx">
                <ion-icon name="close-circle-outline"></ion-icon>
            </div>
        </div>

    </div>

    <div class="details">
        <div class="recentOrders">

            <div class="cardHeader">
                <h2>Daftar Pengajuan</h2>
            </div>

            <div class="filter-chips">
                <button type="button" class="chip active" data-filter="all">Semua</button>
                <button type="button" class="chip" data-filter="menunggu">Menunggu</button>
                <button type="button" class="chip" data-filter="diproses">Diproses</button>
                <button type="button" class="chip" data-filter="diterima">Diterima</button>
                <button type="button" class="chip" data-filter="selesai">Selesai</button>
                <button type="button" class="chip" data-filter="ditolak">Ditolak</button>
                <button type="button" class="chip" data-filter="dibatalkan">Dibatalkan</button>
            </div>

            <table id="pengajuan-table">
                <thead>
                    <tr>
                        <td>No. Pengajuan</td>
                        <td>Mahasiswa</td>
                        <td>Jenis Surat</td>
                        <td>Tanggal</td>
                        <td>Status</td>
                        <td>Aksi</td>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pengajuanSurats as $pengajuan)
                        <tr data-status="{{ $pengajuan->status }}" data-search="{{ strtolower($pengajuan->nomor_pengajuan . ' ' . ($pengajuan->mahasiswa->nama ?? '') . ' ' . ($pengajuan->mahasiswa->nim ?? '') . ' ' . ($pengajuan->kategoriSurat->nama ?? '')) }}">
                            <td>{{ $pengajuan->nomor_pengajuan }}</td>
                            <td>
                                {{ $pengajuan->mahasiswa->nama ?? '-' }}
                                @if ($pengajuan->mahasiswa)
                                    <div class="jenis-cell" style="font-size:0.8rem; color:#999;">
                                        {{ $pengajuan->mahasiswa->nim }}
                                    </div>
                                @endif
                            </td>
                            <td class="jenis-cell">
                                {{ $pengajuan->kategoriSurat->nama ?? '-' }}
                                @if ($pengajuan->catatan)
                                    <div class="ket">{{ $pengajuan->catatan }}</div>
                                @endif
                            </td>
                            <td>{{ $pengajuan->tanggal_pengajuan->format('d M Y') }}</td>
                            <td>
                                <x-status-badge :status="$pengajuan->status" />
                            </td>
                            <td>
                                <a href="{{ route('admin.pengajuan-surat.show', $pengajuan) }}" class="btn-action">
                                    <ion-icon name="create-outline"></ion-icon>
                                    Proses
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr data-status="all">
                            <td colspan="6" style="text-align:center; color:#999;">
                                Belum ada pengajuan surat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

    <script>
        const chips = document.querySelectorAll('.filter-chips .chip');
        const rows = document.querySelectorAll('#pengajuan-table tbody tr');
        const searchInput = document.getElementById('top-search');

        function applyFilters() {
            const activeChip = document.querySelector('.filter-chips .chip.active');
            const filter = activeChip ? activeChip.dataset.filter : 'all';
            const query = searchInput ? searchInput.value.toLowerCase().trim() : '';

            rows.forEach(function (row) {
                const statusOk = filter === 'all' || row.dataset.status === filter;
                const searchText = row.dataset.search || row.textContent.toLowerCase();
                const textOk = !query || searchText.indexOf(query) !== -1;
                row.style.display = (statusOk && textOk) ? '' : 'none';
            });
        }

        chips.forEach(function (chip) {
            chip.addEventListener('click', function () {
                chips.forEach(function (c) {
                    c.classList.remove('active');
                });
                chip.classList.add('active');
                applyFilters();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyFilters);
            searchInput.placeholder = 'Cari nomor, nama, NIM, kategori...';
        }
    </script>

</x-dashboard-layout>