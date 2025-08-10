<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Master Pegawai') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Tombol Tambah -->
                    <a href="{{ route('admin.pegawai.create') }}" class="mb-4 inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                        Tambah Pegawai
                    </a>

                    <!-- Pesan Sukses -->
                    @if (session('success'))
                        <div class="mb-4 p-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Tabel Data -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y-2 divide-gray-200 bg-white text-sm">
                            <thead class="text-left">
                                <tr>
                                    <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">No</th>
                                    <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">Nama Pegawai</th>
                                    <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">Jabatan</th>
                                    <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">Akun Login</th>
                                    <th class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">No. HP</th>
                                    <th class="px-4 py-2">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($pegawais as $pegawai)
                                    <tr>
                                        <td class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">{{ $loop->iteration }}</td>
                                        <td class="whitespace-nowrap px-4 py-2 text-gray-700">{{ $pegawai->nama_pegawai }}</td>
                                        <td class="whitespace-nowrap px-4 py-2 text-gray-700">{{ $pegawai->jabatan }}</td>
                                        <td class="whitespace-nowrap px-4 py-2 text-gray-700">{{ $pegawai->user->email ?? 'Tidak terhubung' }}</td>
                                        <td class="whitespace-nowrap px-4 py-2 text-gray-700">{{ $pegawai->no_hp }}</td>
                                        <td class="whitespace-nowrap px-4 py-2">
                                            <a href="{{ route('admin.pegawai.edit', $pegawai->id) }}" class="inline-block rounded bg-indigo-600 px-4 py-2 text-xs font-medium text-white hover:bg-indigo-700">Edit</a>
                                            <form action="{{ route('admin.pegawai.destroy', $pegawai->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-block rounded bg-red-600 px-4 py-2 text-xs font-medium text-white hover:bg-red-700">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-4 text-center text-gray-500">
                                            Data pegawai tidak ditemukan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                     <!-- Pagination -->
                    <div class="mt-4">
                        {{ $pegawais->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
