<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tindakan extends Model
{
    use HasFactory;

    protected $table = 'tindakan';

    protected $fillable = [
        'nama_tindakan',
        'harga',
    ];

    public function kunjungan()
    {
        return $this->belongsToMany(Kunjungan::class, 'kunjungan_tindakan')
                    ->withPivot('jumlah', 'harga_saat_itu')
                    ->withTimestamps();
    }
}
