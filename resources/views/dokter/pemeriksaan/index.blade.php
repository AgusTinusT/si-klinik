<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Antrian Pemeriksaan Pasien') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <!-- Pesan Sukses -->
                    @if (session('success'))
                        <div class="mb-4 p-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <h3 class="text-lg font-medium mb-4">Pasien Menunggu Pemeriksaan</h3>

                    <!-- Tabel Antrian -->
                    <div class="overflow-x-auto border rounded-lg">
                        <table class="min-w-full divide-y-2 divide-gray-200 bg-white text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900 text-left">Waktu Daftar</th>
                                    <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900 text-left">No. Rekam Medis</th>
                                    <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900 text-left">Nama Pasien</th>
                                    <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900 text-left">Keluhan Awal</th>
                                    <th class="px-4 py-2"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($antrian as $kunjungan)
                                    <tr>
                                        <td class="whitespace-nowrap px-4 py-2 text-gray-700">{{ $kunjungan->created_at->format('H:i') }}</td>
                                        <td class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">{{ $kunjungan->pasien->no_rekam_medis }}</td>
                                        <td class="whitespace-nowrap px-4 py-2 text-gray-700">{{ $kunjungan->pasien->nama_pasien }}</td>
                                        <td class="whitespace-nowrap px-4 py-2 text-gray-700">{{ Str::limit($kunjungan->keluhan, 40) }}</td>
                                        <td class="whitespace-nowrap px-4 py-2">
                                            <a href="{{ route('dokter.pemeriksaan.show', $kunjungan->id) }}" class="inline-block rounded bg-indigo-600 px-4 py-2 text-xs font-medium text-white hover:bg-indigo-700">
                                                Periksa Pasien
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-gray-500">
                                            Tidak ada pasien dalam antrian.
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
