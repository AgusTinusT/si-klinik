<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\Tindakan;
use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PemeriksaanController extends Controller
{

    public function index()
    {
        $pegawai = Auth::user()->pegawai;

        if (!$pegawai) {
            return view('dokter.pemeriksaan.index', ['antrian' => collect()]);
        }

        $antrian = Kunjungan::with('pasien')
            ->where('status', 'Menunggu Pemeriksaan')
            ->where('dokter_id', $pegawai->id)
            ->orderBy('created_at', 'asc')
            ->get();

        return view('dokter.pemeriksaan.index', compact('antrian'));
    }

    public function show(Kunjungan $kunjungan)
    {
        $kunjungan->load(['pasien', 'daftarTindakan', 'resepObat']);

        $masterTindakan = Tindakan::orderBy('nama_tindakan')->get();
        $masterObat = Obat::orderBy('nama_obat')->get();

        return view('dokter.pemeriksaan.show', compact('kunjungan', 'masterTindakan', 'masterObat'));
    }

    public function storeTindakan(Request $request, Kunjungan $kunjungan)
    {
        $request->validate([
            'tindakan_id' => 'required|exists:tindakan,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        $tindakan = Tindakan::find($request->tindakan_id);

        $kunjungan->daftarTindakan()->attach($request->tindakan_id, [
            'jumlah' => $request->jumlah,
            'harga_saat_itu' => $tindakan->harga,
        ]);

        return back()->with('success', 'Tindakan berhasil ditambahkan.');
    }

    public function storeObat(Request $request, Kunjungan $kunjungan)
    {
        $request->validate([
            'obat_id' => 'required|exists:obat,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        $obat = Obat::find($request->obat_id);

        $kunjungan->resepObat()->attach($request->obat_id, [
            'jumlah' => $request->jumlah,
            'harga_saat_itu' => $obat->harga,
        ]);

        return back()->with('success', 'Obat berhasil ditambahkan ke resep.');
    }

    public function destroyTindakan($tindakan_pivot_id)
    {
        DB::table('kunjungan_tindakan')->where('id', $tindakan_pivot_id)->delete();
        return back()->with('success', 'Tindakan berhasil dihapus.');
    }

    public function destroyObat($obat_pivot_id)
    {
        DB::table('kunjungan_obat')->where('id', $obat_pivot_id)->delete();
        return back()->with('success', 'Obat berhasil dihapus dari resep.');
    }

    public function selesaikan(Kunjungan $kunjungan)
    {
        $kunjungan->update(['status' => 'Menunggu Pembayaran']);
        return redirect()->route('dokter.pemeriksaan.index')->with('success', 'Pemeriksaan untuk pasien ' . $kunjungan->pasien->nama_pasien . ' telah selesai.');
    }
}
