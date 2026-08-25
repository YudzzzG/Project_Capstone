<x-dashboard-layout title="Dashboard Admin">

    @php
        $totalPengajuan = \App\Models\PengajuanSurat::count();
        $menunggu = \App\Models\PengajuanSurat::whereIn('status', ['menunggu', 'diproses'])->count();
        $selesai = \App\Models\PengajuanSurat::where('status', 'selesai')->count();
        $ditolak = \App\Models\PengajuanSurat::where('status', 'ditolak')->count();

        $recentPengajuans = \App\Models\PengajuanSurat::with(['mahasiswa', 'kategoriSurat'])
            ->latest('tanggal_pengajuan')
            ->limit(8)
            ->get();

        $recentUsers = \App\Models\User::latest()->limit(6)->get();
    @endphp

    <div class="welcome">
        <div>
            <h2>Selamat datang, {{ auth()->user()->name }}</h2>
            <p>Kelola seluruh pengajuan surat dan pengguna sistem.</p>
        </div>
        <ion-icon class="welcome-icon" name="shield-checkmark-outline"></ion-icon>
    </div>

    <div class="cardBox">
        <div class="card">
            <div>
                <div class="numbers">{{ $totalPengajuan }}</div>
                <div class="cardName">Total Surat</div>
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
                <div class="cardName">Disetujui</div>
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
                <h2>Pengajuan Surat Terbaru</h2>
                <a href="{{ route('admin.pengajuan-surat.index') }}" class="btn">Lihat Semua</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <td>Nama</td>
                        <td>Jenis Surat</td>
                        <td>Tanggal</td>
                        <td>Status</td>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentPengajuans as $pengajuan)
                        <tr>
                            <td>{{ $pengajuan->mahasiswa->nama ?? '-' }}</td>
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

        <div class="recentCustomers">
            <div class="cardHeader">
                <h2>Pengguna Terbaru</h2>
            </div>

            <table>
                @forelse ($recentUsers as $user)
                    <tr>
                        <td width="60px">
                            <div class="imgBx">
                                <img src="{{ asset('assets/imgs/customer01.jpg') }}" alt="">
                            </div>
                        </td>
                        <td>
                            <h4>
                                {{ $user->name }}
                                <br>
                                <span>{{ ucfirst($user->role) }}</span>
                            </h4>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td style="text-align:center; color:#999; padding:20px;">
                            Belum ada pengguna.
                        </td>
                    </tr>
                @endforelse
            </table>
        </div>
    </div>

</x-dashboard-layout>
