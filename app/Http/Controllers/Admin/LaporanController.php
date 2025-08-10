<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Kunjungan;

class LaporanController extends Controller
{
    public function index()
    {
        $kunjunganPerBulan = Kunjungan::select(
                DB::raw("COUNT(*) as jumlah"),
                DB::raw("DATE_FORMAT(tgl_kunjungan, '%Y-%m') as bulan")
            )
            ->groupBy('bulan')
            ->orderBy('bulan', 'asc')
            ->get();

        $labelsKunjungan = $kunjunganPerBulan->pluck('bulan');
        $dataKunjungan = $kunjunganPerBulan->pluck('jumlah');


        $tindakanTerbanyak = DB::table('kunjungan_tindakan')
            ->join('tindakan', 'kunjungan_tindakan.tindakan_id', '=', 'tindakan.id')
            ->select('tindakan.nama_tindakan', DB::raw('SUM(kunjungan_tindakan.jumlah) as total'))
            ->groupBy('tindakan.nama_tindakan')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();

        $labelsTindakan = $tindakanTerbanyak->pluck('nama_tindakan');
        $dataTindakan = $tindakanTerbanyak->pluck('total');


        $obatTerbanyak = DB::table('kunjungan_obat')
            ->join('obat', 'kunjungan_obat.obat_id', '=', 'obat.id')
            ->select('obat.nama_obat', DB::raw('SUM(kunjungan_obat.jumlah) as total'))
            ->groupBy('obat.nama_obat')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();

        $labelsObat = $obatTerbanyak->pluck('nama_obat');
        $dataObat = $obatTerbanyak->pluck('total');


        return view('admin.laporan.index', compact(
            'labelsKunjungan', 'dataKunjungan',
            'labelsTindakan', 'dataTindakan',
            'labelsObat', 'dataObat'
        ));
    }
}
