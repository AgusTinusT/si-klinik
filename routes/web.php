<?php

use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\ObatController;
use App\Http\Controllers\Admin\PegawaiController;
use App\Http\Controllers\Admin\TindakanController;
use App\Http\Controllers\Dokter\PemeriksaanController;
use App\Http\Controllers\Kasir\PembayaranController;
use App\Http\Controllers\Pendaftaran\KunjunganController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Grup untuk semua route yang memerlukan autentikasi (login)
Route::middleware('auth')->group(function () {

    // Route untuk Profile User
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- GRUP UNTUK ADMIN ---
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        // Route untuk Master Obat
        Route::resource('obat', ObatController::class);
        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::resource('pegawai', PegawaiController::class);
        Route::resource('tindakan', TindakanController::class);
    });

    // --- GRUP UNTUK PETUGAS PENDAFTARAN ---
    Route::middleware(['role:pendaftaran'])->prefix('pendaftaran')->name('pendaftaran.')->group(function () {
        // Route untuk Pendaftaran Kunjungan
        Route::resource('kunjungan', KunjunganController::class);
    });

    // --- GRUP UNTUK DOKTER ---
    Route::middleware(['role:dokter'])->prefix('dokter')->name('dokter.')->group(function () {
        // Halaman utama (daftar antrian pasien)
        Route::get('pemeriksaan', [PemeriksaanController::class, 'index'])->name('pemeriksaan.index');
        // Halaman detail pemeriksaan untuk satu pasien
        Route::get('pemeriksaan/{kunjungan}', [PemeriksaanController::class, 'show'])->name('pemeriksaan.show');
        // Aksi untuk menyimpan tindakan
        Route::post('pemeriksaan/{kunjungan}/tindakan', [PemeriksaanController::class, 'storeTindakan'])->name('pemeriksaan.storeTindakan');
        // Aksi untuk menyimpan resep obat
        Route::post('pemeriksaan/{kunjungan}/obat', [PemeriksaanController::class, 'storeObat'])->name('pemeriksaan.storeObat');
        // Aksi untuk menghapus tindakan yang sudah ditambahkan
        Route::delete('pemeriksaan/tindakan/{tindakan_pivot_id}', [PemeriksaanController::class, 'destroyTindakan'])->name('pemeriksaan.destroyTindakan');
        // Aksi untuk menghapus obat yang sudah ditambahkan
        Route::delete('pemeriksaan/obat/{obat_pivot_id}', [PemeriksaanController::class, 'destroyObat'])->name('pemeriksaan.destroyObat');
        // Aksi untuk menyelesaikan pemeriksaan
        Route::post('pemeriksaan/{kunjungan}/selesai', [PemeriksaanController::class, 'selesaikan'])->name('pemeriksaan.selesaikan');
    });

    Route::middleware(['role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {
        // Halaman utama (daftar tagihan)
        Route::get('pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');

        // Halaman detail tagihan
        Route::get('pembayaran/{kunjungan}', [PembayaranController::class, 'show'])->name('pembayaran.show');

        // Aksi untuk memproses pembayaran
        Route::post('pembayaran/{kunjungan}', [PembayaranController::class, 'store'])->name('pembayaran.store');
    });
});

require __DIR__ . '/auth.php';
