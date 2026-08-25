<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pengajuan Surat
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold">
                            Daftar Pengajuan Surat
                        </h3>

                        <a
                            href="{{ route('mahasiswa.pengajuan-surat.create') }}"
                            class="bg-blue-600 text-white px-4 py-2 rounded"
                        >
                            + Ajukan Surat
                        </a>
                    </div>

                    <div class="overflow-x-auto">

                        <table class="w-full border-collapse border border-gray-300">

                            <thead>
                                <tr class="bg-gray-100">

                                    <th class="border border-gray-300 px-4 py-2">
                                        No
                                    </th>

                                    <th class="border border-gray-300 px-4 py-2">
                                        Nomor Pengajuan
                                    </th>

                                    <th class="border border-gray-300 px-4 py-2">
                                        Kategori Surat
                                    </th>

                                    <th class="border border-gray-300 px-4 py-2">
                                        Tanggal
                                    </th>

                                    <th class="border border-gray-300 px-4 py-2">
                                        Status
                                    </th>

                                    <th class="border border-gray-300 px-4 py-2">
                                        Catatan
                                    </th>

                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($pengajuanSurats as $pengajuan)

                                    <tr>

                                        <td class="border border-gray-300 px-4 py-2">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="border border-gray-300 px-4 py-2">
                                            {{ $pengajuan->nomor_pengajuan }}
                                        </td>

                                        <td class="border border-gray-300 px-4 py-2">
                                            {{ $pengajuan->kategoriSurat->nama }}
                                        </td>

                                        <td class="border border-gray-300 px-4 py-2">
                                            {{ $pengajuan->tanggal_pengajuan->format('d-m-Y') }}
                                        </td>

                                        <td class="border border-gray-300 px-4 py-2">
                                            {{ ucfirst($pengajuan->status) }}
                                        </td>

                                        <td class="border border-gray-300 px-4 py-2">
                                            {{ $pengajuan->catatan ?? '-' }}
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td
                                            colspan="7"
                                            class="border border-gray-300 px-4 py-4 text-center"
                                        >
                                            Belum ada pengajuan surat.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>
            </div>

        </div>
    </div>

</x-app-layout>