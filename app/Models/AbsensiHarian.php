<?php

namespace App\Models;

use App\Models\AbsensiDetail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AbsensiHarian extends Model
{
    use HasFactory;

    protected $table = 'absensi_harian';
    protected $fillable = ['absensi_bulanan_id', 'tanggal'];

    public function bulanan()
    {
        return $this->belongsTo(AbsensiBulanan::class, 'absensi_bulanan_id', 'id');
    }

    public function detail()
    {
        return $this->hasMany(AbsensiDetail::class, 'absensi_harian_id', 'id');
    }
}
