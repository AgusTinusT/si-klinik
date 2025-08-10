
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Kunjungan Hari Ini') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Tombol Tambah Kunjungan -->
                    <div class="mb-6">
                        <a href="{{ route('pendaftaran.kunjungan.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                            + Daftarkan Kunjungan Baru
                        </a>
                    </div>

                    <!-- Pesan Sukses Setelah Submit Form -->
                    @if (session('success'))
                        <div class="mb-4 p-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Tabel Data Kunjungan Hari Ini -->
                    <div class="overflow-x-auto border-t">
                        <table class="min-w-full divide-y-2 divide-gray-200 bg-white text-sm">
                            <thead class="bg-gray-50 text-left">
                                <tr>
                                    <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">No. Antrian</th>
                                    <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">No. Rekam Medis</th>
                                    <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">Nama Pasien</th>
                                    <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">Dokter Tujuan</th>
                                    <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">Keluhan</th>
                                    <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($kunjunganHariIni as $kunjungan)
                                    <tr>
                                        <td class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">{{ $loop->iteration }}</td>
                                        <td class="whitespace-nowrap px-4 py-2 text-gray-700">{{ $kunjungan->pasien->no_rekam_medis }}</td>
                                        <td class="whitespace-nowrap px-4 py-2 text-gray-700">{{ $kunjungan->pasien->nama_pasien }}</td>
                                        <td class="whitespace-nowrap px-4 py-2 text-gray-700">{{ $kunjungan->dokter->nama_pegawai }}</td>
                                        <td class="whitespace-nowrap px-4 py-2 text-gray-700">{{ Str::limit($kunjungan->keluhan, 30) }}</td>
                                        <td class="whitespace-nowrap px-4 py-2">
                                            <span class="inline-flex items-center justify-center rounded-full bg-amber-100 px-2.5 py-0.5 text-amber-700">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="-ms-1 me-1.5 h-4 w-4">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <p class="whitespace-nowrap text-sm">{{ $kunjungan->status }}</p>
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-4 text-center text-gray-500">
                                            Belum ada pasien yang mendaftar hari ini.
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
