<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pendaftaran Kunjungan Pasien') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('pendaftaran.kunjungan.store') }}">
                        @csrf
                        <!-- Tipe Pasien -->
                        <div class="mb-4">
                            <x-input-label for="tipe_pasien" :value="__('Tipe Pasien')" />
                            <select name="tipe_pasien" id="tipe_pasien" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="lama">Pasien Lama</option>
                                <option value="baru">Pasien Baru</option>
                            </select>
                        </div>

                        <!-- Form Pasien Lama -->
                        <div id="form-pasien-lama" class="mb-4">
                            <x-input-label for="pasien_id" :value="__('Pilih Pasien')" />
                            <select name="pasien_id" id="pasien_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">-- Pilih Pasien --</option>
                                @foreach($pasiens as $pasien)
                                    <option value="{{ $pasien->id }}">{{ $pasien->no_rekam_medis }} - {{ $pasien->nama_pasien }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Form Pasien Baru -->
                        <div id="form-pasien-baru" class="hidden space-y-4">
                            <div>
                                <x-input-label for="nama_pasien" :value="__('Nama Pasien')" />
                                <x-text-input id="nama_pasien" name="nama_pasien" type="text" class="mt-1 block w-full" />
                            </div>
                            <div>
                                <x-input-label for="tgl_lahir" :value="__('Tanggal Lahir')" />
                                <x-text-input id="tgl_lahir" name="tgl_lahir" type="date" class="mt-1 block w-full" />
                            </div>
                            <div>
                                <x-input-label for="jenis_kelamin" :value="__('Jenis Kelamin')" />
                                <select name="jenis_kelamin" id="jenis_kelamin" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div>
                                <x-input-label for="alamat" :value="__('Alamat')" />
                                <textarea id="alamat" name="alamat" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"></textarea>
                            </div>
                        </div>

                        <hr class="my-6">

                        <!-- Form Kunjungan -->
                        <div class="space-y-4">
                            <div>
                                <x-input-label for="dokter_id" :value="__('Pilih Dokter')" />
                                <select name="dokter_id" id="dokter_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                     @foreach($dokters as $dokter)
                                        <option value="{{ $dokter->id }}">{{ $dokter->nama_pegawai }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <x-input-label for="keluhan" :value="__('Keluhan')" />
                                <textarea id="keluhan" name="keluhan" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required></textarea>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <x-primary-button>
                                {{ __('Daftarkan Kunjungan') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('tipe_pasien').addEventListener('change', function () {
            var tipe = this.value;
            if (tipe === 'baru') {
                document.getElementById('form-pasien-lama').classList.add('hidden');
                document.getElementById('form-pasien-baru').classList.remove('hidden');
            } else {
                document.getElementById('form-pasien-lama').classList.remove('hidden');
                document.getElementById('form-pasien-baru').classList.add('hidden');
            }
        });
    </script>
</x-app-layout>
