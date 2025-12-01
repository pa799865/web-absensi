<?php

namespace App\Models;

use App\Models\AbsensiHarian;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AbsensiBulanan extends Model
{
    use HasFactory;

    protected $table = 'absensi_bulanan';
    protected $fillable = ['bulan', 'tahun'];

    public function harian()
    {
        return $this->hasMany(AbsensiHarian::class, 'absensi_bulanan_id', 'id');
    }
}
