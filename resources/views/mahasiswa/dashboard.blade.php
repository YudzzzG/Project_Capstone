<x-dashboard-layout title="Dashboard Mahasiswa">

    @php
        $mahasiswa = auth()->user()->mahasiswa;
        $pengajuans = $mahasiswa
            ? $mahasiswa->pengajuanSurats()->with('kategoriSurat')->latest('tanggal_pengajuan')->get()
            : collect();

        $total = $pengajuans->count();
        $diproses = $pengajuans->where('status', 'diproses')->count();
        $ditolak = $pengajuans->where('status', 'ditolak')->count();
        $selesai = $pengajuans->where('status', 'selesai')->count();
        $menunggu = $pengajuans->whereIn('status', ['menunggu', 'diproses'])->count();
    @endphp

    <div class="welcome">
        <div>
            <h2>Halo, {{ $mahasiswa->nama ?? auth()->user()->name }}</h2>
            <p>Pantau status pengajuan suratmu di sini.</p>
        </div>
        <ion-icon class="welcome-icon" name="school-outline"></ion-icon>
    </div>

    <div class="cardBox">
        <div class="card">
            <div>
                <div class="numbers">{{ $total }}</div>
                <div class="cardName">Total Pengajuan</div>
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
                <div class="numbers">{{ $selesai }}</div>
                <div class="cardName">Selesai</div>
            </div>
            <div class="iconBx">
                <ion-icon name="checkmark-circle-outline"></ion-icon>
            </div>
        </div>

        <div class="card">
            <div>
                <div class="numbers">{{ $ditolak }}</div>
                <div class="cardName">Ditolak</div>
            </div>
            <div class="iconBx">
                <ion-icon name="close-circle-outline"></ion-icon>
            </div>
        </div>
    </div>

    <div class="details">
        <div class="recentOrders">
            <div class="cardHeader">
                <h2>Riwayat Pengajuan Surat</h2>
                <a href="{{ route('mahasiswa.pengajuan-surat.create') }}" class="btn">Ajukan Surat</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <td>No. Pengajuan</td>
                        <td>Jenis Surat</td>
                        <td>Tanggal</td>
                        <td>Status</td>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuans as $pengajuan)
                        <tr>
                            <td>{{ $pengajuan->nomor_pengajuan }}</td>
                            <td>{{ $pengajuan->kategoriSurat->nama ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->format('d M Y') }}</td>
                            <td>
                                <x-status-badge :status="$pengajuan->status" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center; color:#999;">
                                Belum ada pengajuan surat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="infoCard">
            <h3>Data Mahasiswa</h3>
            <div class="info-grid">
                <div class="info-item">
                    <div class="label">NIM</div>
                    <div class="value">{{ $mahasiswa->nim ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="label">Nama</div>
                    <div class="value">{{ $mahasiswa->nama ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="label">Program Studi</div>
                    <div class="value">{{ $mahasiswa->prodi ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <div class="label">Angkatan</div>
                    <div class="value">{{ $mahasiswa->angkatan ?? '-' }}</div>
                </div>
            </div>
            <a href="{{ route('profile.edit') }}"
                style="display:inline-flex; align-items:center; gap:6px; margin-top:15px; color:#9333ea; text-decoration:none; font-weight:500;">
                <ion-icon name="person-outline"></ion-icon>
                Lihat Profil
            </a>
        </div>
    </div>

</x-dashboard-layout>
