<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ajukan Surat
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <h3 class="text-lg font-semibold mb-6">
                        Form Pengajuan Surat
                    </h3>

                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-100 text-red-700 rounded">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form
                        action="{{ route('mahasiswa.pengajuan-surat.store') }}"
                        method="POST"
                        enctype="multipart/form-data"
                    >

                        @csrf

                        {{-- Kategori Surat --}}
                        <div class="mb-6">

                            <label
                                for="kategori_surat_id"
                                class="block font-medium text-sm text-gray-700 mb-2"
                            >
                                Kategori Surat
                            </label>

                            <select
                                name="kategori_surat_id"
                                id="kategori_surat_id"
                                class="w-full border-gray-300 rounded-md shadow-sm"
                                required
                            >

                                <option value="">
                                    -- Pilih Kategori Surat --
                                </option>

                                @foreach ($kategoriSurats as $kategori)

                                    <option value="{{ $kategori->id }}">
                                        {{ $kategori->nama }}
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        {{-- Persyaratan --}}
                        <div id="persyaratan-container" class="mb-6 hidden">

                            <h4 class="font-semibold text-gray-800 mb-3">
                                Persyaratan Surat
                            </h4>

                            <div id="persyaratan-list"></div>

                        </div>


                        {{-- Tombol --}}
                        <div class="flex justify-end gap-2">

                            <a
                                href="{{ route('mahasiswa.pengajuan-surat.index') }}"
                                class="px-4 py-2 bg-gray-500 text-white rounded"
                            >
                                Kembali
                            </a>

                            <button
                                type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded"
                            >
                                Ajukan Surat
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>


    {{-- JavaScript --}}
    <script>

        const kategoriSelect = document.getElementById('kategori_surat_id');

        const persyaratanContainer =
            document.getElementById('persyaratan-container');

        const persyaratanList =
            document.getElementById('persyaratan-list');


        kategoriSelect.addEventListener('change', function () {

            const kategoriId = this.value;

            persyaratanList.innerHTML = '';

            persyaratanContainer.classList.add('hidden');


            if (!kategoriId) {
                return;
            }


            fetch(
                `/mahasiswa/pengajuan-surat/persyaratan/${kategoriId}`
            )
                .then(response => response.json())

                .then(data => {

                    if (data.length === 0) {

                        persyaratanList.innerHTML = `
                            <p class="text-gray-500">
                                Tidak ada persyaratan untuk kategori ini.
                            </p>
                        `;

                    } else {

                        data.forEach(function (persyaratan) {

                            const wajibText =
                                persyaratan.wajib
                                    ? 'Wajib'
                                    : 'Opsional';

                            persyaratanList.innerHTML += `

                                <div class="mb-4">

                                    <label class="block font-medium text-sm text-gray-700 mb-2">

                                        ${persyaratan.nama}

                                        <span class="text-gray-500">
                                            (${wajibText})
                                        </span>

                                    </label>

                                    <input
                                        type="file"
                                        name="dokumen[${persyaratan.id}]"
                                        class="w-full border border-gray-300 rounded-md p-2"
                                        ${persyaratan.wajib ? 'required' : ''}
                                    >

                                </div>

                            `;

                        });

                    }

                    persyaratanContainer.classList.remove('hidden');

                })

                .catch(error => {

                    console.error(error);

                    persyaratanList.innerHTML = `
                        <p class="text-red-600">
                            Gagal mengambil data persyaratan.
                        </p>
                    `;

                    persyaratanContainer.classList.remove('hidden');

                });

        });

    </script>

</x-app-layout>