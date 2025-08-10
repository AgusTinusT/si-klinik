<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Klinik') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- Grafik Kunjungan per Bulan -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="font-semibold mb-4">Jumlah Kunjungan per Bulan</h3>
                        <canvas id="kunjunganChart"></canvas>
                    </div>
                </div>

                <!-- Grafik Tindakan Terbanyak -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="font-semibold mb-4">5 Tindakan Paling Sering Dilakukan</h3>
                         <canvas id="tindakanChart"></canvas>
                    </div>
                </div>

                <!-- Grafik Obat Terbanyak -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg lg:col-span-2">
                    <div class="p-6 text-gray-900">
                        <h3 class="font-semibold mb-4">5 Obat Paling Sering Diresepkan</h3>
                         <canvas id="obatChart"></canvas>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Data dari Controller di-encode ke JSON agar bisa dibaca JavaScript
        const labelsKunjungan = @json($labelsKunjungan);
        const dataKunjungan = @json($dataKunjungan);

        const labelsTindakan = @json($labelsTindakan);
        const dataTindakan = @json($dataTindakan);

        const labelsObat = @json($labelsObat);
        const dataObat = @json($dataObat);

        // Inisialisasi Grafik Kunjungan
        new Chart(document.getElementById('kunjunganChart'), {
            type: 'line', // Tipe grafik: line, bar, pie, dll.
            data: {
                labels: labelsKunjungan,
                datasets: [{
                    label: 'Jumlah Kunjungan',
                    data: dataKunjungan,
                    borderColor: 'rgb(75, 192, 192)',
                    tension: 0.1
                }]
            }
        });

        // Inisialisasi Grafik Tindakan
        new Chart(document.getElementById('tindakanChart'), {
            type: 'bar',
            data: {
                labels: labelsTindakan,
                datasets: [{
                    label: 'Total Dilakukan',
                    data: dataTindakan,
                    backgroundColor: 'rgba(255, 159, 64, 0.7)',
                }]
            },
            options: {
                indexAxis: 'y', // Membuat bar chart menjadi horizontal
            }
        });

        // Inisialisasi Grafik Obat
        new Chart(document.getElementById('obatChart'), {
            type: 'bar',
            data: {
                labels: labelsObat,
                datasets: [{
                    label: 'Total Diresepkan',
                    data: dataObat,
                    backgroundColor: 'rgba(153, 102, 255, 0.7)',
                }]
            }
        });
    </script>
    @endpush
</x-app-layout>
