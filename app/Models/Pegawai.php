<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;
    protected $table = 'pegawai';

    protected $fillable = [
        'user_id',
        'nama_pegawai',
        'jabatan',
        'alamat',
        'no_hp',
    ];

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class, 'dokter_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
