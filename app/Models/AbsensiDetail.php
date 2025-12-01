<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AbsensiDetail extends Model
{
    use HasFactory;

    protected $table = 'absensi_detail';
    protected $fillable = [
        'absensi_harian_id',
        'karyawan_id',
        'jam_masuk',
        'bukti_masuk',
        'deskripsi_masuk',
        'jam_pulang',
        'bukti_pulang',
        'deskripsi_pulang',
        'keterangan',
        'uang_makan',
        'izin',
        'deskripsi_izin',
        'bukti_sakit',
        'deskripsi_sakit'
    ];

    public function harian()
    {
        return $this->belongsTo(AbsensiHarian::class, 'absensi_harian_id');
    }

    public function karyawan()
    {
        return $this->belongsTo(User::class, 'karyawan_id');
    }
}
