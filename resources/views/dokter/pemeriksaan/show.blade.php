<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pemeriksaan Pasien: {{ $kunjungan->pasien->nama_pasien }} ({{ $kunjungan->pasien->no_rekam_medis }})
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Kolom Kiri: Detail Pasien & Keluhan -->
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-medium mb-2">Detail Pasien</h3>
                        <p><strong>Nama:</strong> {{ $kunjungan->pasien->nama_pasien }}</p>
                        <p><strong>Tgl Lahir:</strong> {{ \Carbon\Carbon::parse($kunjungan->pasien->tgl_lahir)->isoFormat('D MMMM Y') }} (Usia: {{ \Carbon\Carbon::parse($kunjungan->pasien->tgl_lahir)->age }} tahun)</p>
                        <p><strong>Jenis Kelamin:</strong> {{ $kunjungan->pasien->jenis_kelamin }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-medium mb-2">Keluhan Awal</h3>
                        <p class="text-gray-700">{{ $kunjungan->keluhan }}</p>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Form Tindakan & Obat -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Pesan Sukses/Error -->
                @if (session('success'))
                    <div class="p-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="p-4 text-sm text-red-700 bg-red-100 rounded-lg">
                        <p class="font-bold">Oops! Ada kesalahan:</p>
                        <ul class="list-disc list-inside mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form Tambah Tindakan -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium mb-4">Tambah Tindakan Medis</h3>
                    <form action="{{ route('dokter.pemeriksaan.storeTindakan', $kunjungan->id) }}" method="POST" class="flex items-end space-x-4">
                        @csrf
                        <div class="flex-grow">
                            <x-input-label for="tindakan_id" :value="__('Pilih Tindakan')" />
                            <select name="tindakan_id" id="tindakan_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                @foreach ($masterTindakan as $tindakan)
                                    <option value="{{ $tindakan->id }}">{{ $tindakan->nama_tindakan }} (Rp {{ number_format($tindakan->harga) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="jumlah_tindakan" :value="__('Jumlah')" />
                            <x-text-input id="jumlah_tindakan" name="jumlah" type="number" class="mt-1 block w-24" value="1" min="1" />
                        </div>
                        <x-primary-button>+ Tambah</x-primary-button>
                    </form>
                </div>

                <!-- Form Tambah Resep Obat -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium mb-4">Tambah Resep Obat</h3>
                    <form action="{{ route('dokter.pemeriksaan.storeObat', $kunjungan->id) }}" method="POST" class="flex items-end space-x-4">
                        @csrf
                        <div class="flex-grow">
                            <x-input-label for="obat_id" :value="__('Pilih Obat')" />
                            <select name="obat_id" id="obat_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                @foreach ($masterObat as $obat)
                                    <option value="{{ $obat->id }}">{{ $obat->nama_obat }} (Rp {{ number_format($obat->harga) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="jumlah_obat" :value="__('Jumlah')" />
                            <x-text-input id="jumlah_obat" name="jumlah" type="number" class="mt-1 block w-24" value="1" min="1" />
                        </div>
                        <x-primary-button>+ Tambah</x-primary-button>
                    </form>
                </div>

                <!-- Daftar Tindakan & Obat yang Sudah Ditambahkan -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium mb-4">Ringkasan Pemeriksaan</h3>
                    <!-- Daftar Tindakan -->
                    <h4 class="font-semibold">Tindakan yang Diberikan:</h4>
                    @if ($kunjungan->daftarTindakan->isEmpty())
                        <p class="text-gray-500 text-sm mt-2">Belum ada tindakan yang ditambahkan.</p>
                    @else
                        <ul class="list-disc list-inside mt-2 space-y-1">
                            @foreach ($kunjungan->daftarTindakan as $tindakan)
                                <li class="flex justify-between items-center">
                                    <span>{{ $tindakan->nama_tindakan }} (x{{ $tindakan->pivot->jumlah }})</span>
                                    <form action="{{ route('dokter.pemeriksaan.destroyTindakan', $tindakan->pivot->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 text-sm">Hapus</button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <!-- Daftar Obat -->
                    <h4 class="font-semibold mt-6">Resep Obat:</h4>
                     @if ($kunjungan->resepObat->isEmpty())
                        <p class="text-gray-500 text-sm mt-2">Belum ada obat yang diresepkan.</p>
                    @else
                        <ul class="list-disc list-inside mt-2 space-y-1">
                            @foreach ($kunjungan->resepObat as $obat)
                                <li class="flex justify-between items-center">
                                    <span>{{ $obat->nama_obat }} (x{{ $obat->pivot->jumlah }})</span>
                                    <form action="{{ route('dokter.pemeriksaan.destroyObat', $obat->pivot->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 text-sm">Hapus</button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <!-- Tombol Selesaikan Pemeriksaan -->
                    <div class="mt-8 border-t pt-4 flex justify-end">
                        <form action="{{ route('dokter.pemeriksaan.selesaikan', $kunjungan->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menyelesaikan pemeriksaan untuk pasien ini?');">
                            @csrf
                            <x-primary-button class="bg-green-600 hover:bg-green-700">
                                Selesaikan Pemeriksaan
                            </x-primary-button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
