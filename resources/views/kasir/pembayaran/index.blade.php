<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Tagihan Pasien') }}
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

                    <h3 class="text-lg font-medium mb-4">Pasien Menunggu Pembayaran</h3>

                    <!-- Tabel Daftar Tagihan -->
                    <div class="overflow-x-auto border rounded-lg">
                        <table class="min-w-full divide-y-2 divide-gray-200 bg-white text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900 text-left">Waktu Selesai Periksa</th>
                                    <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900 text-left">No. Rekam Medis</th>
                                    <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900 text-left">Nama Pasien</th>
                                    <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900 text-left">Dokter Pemeriksa</th>
                                    <th class="px-4 py-2"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($daftarTagihan as $kunjungan)
                                    <tr>
                                        <td class="whitespace-nowrap px-4 py-2 text-gray-700">{{ $kunjungan->updated_at->format('d/m/Y H:i') }}</td>
                                        <td class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">{{ $kunjungan->pasien->no_rekam_medis }}</td>
                                        <td class="whitespace-nowrap px-4 py-2 text-gray-700">{{ $kunjungan->pasien->nama_pasien }}</td>
                                        <td class="whitespace-nowrap px-4 py-2 text-gray-700">{{ $kunjungan->dokter->nama_pegawai }}</td>
                                        <td class="whitespace-nowrap px-4 py-2">
                                            <a href="{{ route('kasir.pembayaran.show', $kunjungan->id) }}" class="inline-block rounded bg-blue-600 px-4 py-2 text-xs font-medium text-white hover:bg-blue-700">
                                                Lihat Tagihan
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-gray-500">
                                            Tidak ada tagihan yang perlu dibayar.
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
