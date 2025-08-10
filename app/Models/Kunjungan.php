<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    use HasFactory;
    protected $table = 'kunjungan';

    protected $fillable = [
        'pasien_id',
        'dokter_id',
        'tgl_kunjungan',
        'keluhan',
        'status',
    ];

    public function pasien()
    {
        return $this->belongsTo(Pasien::class);
    }

    public function dokter()
    {
        return $this->belongsTo(Pegawai::class, 'dokter_id');
    }

    public function daftarTindakan()
    {
        return $this->belongsToMany(Tindakan::class, 'kunjungan_tindakan')
            ->withPivot('jumlah', 'harga_saat_itu')
            ->withTimestamps();
    }

    public function resepObat()
    {
        return $this->belongsToMany(Obat::class, 'kunjungan_obat')
            ->withPivot('jumlah', 'harga_saat_itu')
            ->withTimestamps();
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }
}
