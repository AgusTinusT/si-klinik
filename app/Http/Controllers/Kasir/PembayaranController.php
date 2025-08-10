<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $daftarTagihan = Kunjungan::with('pasien', 'dokter')
            ->where('status', 'Menunggu Pembayaran')
            ->latest()
            ->get();

        return view('kasir.pembayaran.index', compact('daftarTagihan'));
    }

    public function show(Kunjungan $kunjungan)
    {
        $kunjungan->load(['pasien', 'daftarTindakan', 'resepObat']);

        $totalTindakan = 0;
        foreach ($kunjungan->daftarTindakan as $tindakan) {
            $totalTindakan += $tindakan->pivot->harga_saat_itu * $tindakan->pivot->jumlah;
        }

        $totalObat = 0;
        foreach ($kunjungan->resepObat as $obat) {
            $totalObat += $obat->pivot->harga_saat_itu * $obat->pivot->jumlah;
        }

        $totalTagihan = $totalTindakan + $totalObat;

        return view('kasir.pembayaran.show', compact('kunjungan', 'totalTindakan', 'totalObat', 'totalTagihan'));
    }

    public function store(Request $request, Kunjungan $kunjungan)
    {
        $request->validate([
            'total_tagihan' => 'required|integer',
        ]);

        Pembayaran::create([
            'kunjungan_id' => $kunjungan->id,
            'total_tagihan' => $request->total_tagihan,
            'metode_pembayaran' => 'Tunai',
        ]);

        $kunjungan->update(['status' => 'Selesai']);

        return redirect()->route('kasir.pembayaran.index')->with('success', 'Pembayaran untuk pasien ' . $kunjungan->pasien->nama_pasien . ' berhasil diproses.');
    }
}
