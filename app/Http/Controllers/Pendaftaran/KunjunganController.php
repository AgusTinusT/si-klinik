<?php

namespace App\Http\Controllers\Pendaftaran;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class KunjunganController extends Controller
{
    public function index()
    {
        $kunjunganHariIni = Kunjungan::with(['pasien', 'dokter'])
            ->whereDate('tgl_kunjungan', Carbon::today())
            ->latest()->get();

        return view('pendaftaran.kunjungan.index', compact('kunjunganHariIni'));
    }

    public function create()
    {
        $pasiens = Pasien::orderBy('nama_pasien', 'asc')->get();
        $dokters = Pegawai::where('jabatan', 'Dokter')->get();

        return view('pendaftaran.kunjungan.create', compact('pasiens', 'dokters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipe_pasien' => 'required|in:lama,baru',
            'pasien_id' => 'required_if:tipe_pasien,lama|nullable|exists:pasien,id',
            'nama_pasien' => 'required_if:tipe_pasien,baru|string|max:255',
            'tgl_lahir' => 'required_if:tipe_pasien,baru|date',
            'jenis_kelamin' => 'required_if:tipe_pasien,baru|in:Laki-laki,Perempuan',
            'alamat' => 'required_if:tipe_pasien,baru|string',
            'dokter_id' => 'required|exists:pegawai,id',
            'keluhan' => 'required|string',
        ]);

        $pasienId = $request->pasien_id;

        if ($request->tipe_pasien == 'baru') {
            $noRekamMedis = Carbon::now()->format('Ymd') . '-' . mt_rand(100, 999);

            $pasienBaru = Pasien::create([
                'no_rekam_medis' => $noRekamMedis,
                'nama_pasien' => $request->nama_pasien,
                'tgl_lahir' => $request->tgl_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
                'alamat' => $request->alamat,
            ]);
            $pasienId = $pasienBaru->id;
        }

        Kunjungan::create([
            'pasien_id' => $pasienId,
            'dokter_id' => $request->dokter_id,
            'tgl_kunjungan' => Carbon::today(),
            'keluhan' => $request->keluhan,
            'status' => 'Menunggu Pemeriksaan',
        ]);

        return redirect()->route('pendaftaran.kunjungan.index')
            ->with('success', 'Pasien berhasil didaftarkan untuk kunjungan.');
    }
}
