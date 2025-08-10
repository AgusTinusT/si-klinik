<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Tagihan: {{ $kunjungan->pasien->nama_pasien }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 text-gray-900">
                    <!-- Informasi Kunjungan -->
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900">Informasi Kunjungan</h3>
                        <div class="mt-2 text-sm text-gray-600">
                            <p><strong>No. Rekam Medis:</strong> {{ $kunjungan->pasien->no_rekam_medis }}</p>
                            <p><strong>Nama Pasien:</strong> {{ $kunjungan->pasien->nama_pasien }}</p>
                            <p><strong>Tanggal Kunjungan:</strong> {{ \Carbon\Carbon::parse($kunjungan->tgl_kunjungan)->isoFormat('D MMMM Y') }}</p>
                            <p><strong>Dokter:</strong> {{ $kunjungan->dokter->nama_pegawai }}</p>
                        </div>
                    </div>

                    <!-- Rincian Biaya -->
                    <div class="border-t pt-6">
                        <h3 class="text-lg font-medium text-gray-900">Rincian Biaya</h3>

                        <!-- Biaya Tindakan -->
                        <div class="mt-4">
                            <h4 class="font-semibold">Biaya Tindakan Medis</h4>
                            <table class="min-w-full mt-2">
                                <tbody class="divide-y divide-gray-200">
                                    @forelse ($kunjungan->daftarTindakan as $tindakan)
                                        <tr>
                                            <td class="py-2">{{ $tindakan->nama_tindakan }} (x{{ $tindakan->pivot->jumlah }})</td>
                                            <td class="py-2 text-right">Rp {{ number_format($tindakan->pivot->harga_saat_itu * $tindakan->pivot->jumlah, 0, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="py-2 text-gray-500">Tidak ada tindakan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <tfoot class="border-t-2 font-bold">
                                    <tr>
                                        <td class="py-2">Subtotal Tindakan</td>
                                        <td class="py-2 text-right">Rp {{ number_format($totalTindakan, 0, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <!-- Biaya Obat -->
                        <div class="mt-6">
                            <h4 class="font-semibold">Biaya Resep Obat</h4>
                             <table class="min-w-full mt-2">
                                <tbody class="divide-y divide-gray-200">
                                    @forelse ($kunjungan->resepObat as $obat)
                                        <tr>
                                            <td class="py-2">{{ $obat->nama_obat }} (x{{ $obat->pivot->jumlah }})</td>
                                            <td class="py-2 text-right">Rp {{ number_format($obat->pivot->harga_saat_itu * $obat->pivot->jumlah, 0, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="py-2 text-gray-500">Tidak ada resep obat.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <tfoot class="border-t-2 font-bold">
                                    <tr>
                                        <td class="py-2">Subtotal Obat</td>
                                        <td class="py-2 text-right">Rp {{ number_format($totalObat, 0, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <!-- Total Keseluruhan -->
                        <div class="mt-8 border-t-2 border-gray-900 pt-4">
                            <div class="flex justify-between items-center text-xl font-bold">
                                <span>TOTAL TAGIHAN</span>
                                <span>Rp {{ number_format($totalTagihan, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- Tombol Aksi Pembayaran -->
                        <div class="mt-8 flex justify-end">
                            <form action="{{ route('kasir.pembayaran.store', $kunjungan->id) }}" method="POST" onsubmit="return confirm('Konfirmasi pembayaran untuk pasien ini? Tindakan ini tidak dapat dibatalkan.');">
                                @csrf
                                <input type="hidden" name="total_tagihan" value="{{ $totalTagihan }}">
                                <x-primary-button class="bg-green-600 hover:bg-green-700 focus:bg-green-700 active:bg-green-800 focus:ring-green-500">
                                    Proses Pembayaran & Tandai Lunas
                                </x-primary-button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
