<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\AbsensiDetail;
use App\Models\AbsensiHarian;
use App\Models\AbsensiBulanan;

class TableController extends Controller
{
    public function index () {
        return view('admin.buattabel');
    }
   public function generate(Request $request)
{
    $bulan = $request->bulan;
    $tahun = $request->tahun;

    $cek = AbsensiBulanan::where('bulan', $bulan)->where('tahun', $tahun)->first();
    if ($cek) {
        return back()->with('error', 'Absensi bulan ini sudah dibuat!');
    }

    // Buat header absensi
    $absensiBulanan = AbsensiBulanan::create([
        'bulan' => $bulan,
        'tahun' => $tahun
    ]);

    $karyawan = User::where('role', 'karyawan')->get();
    $totalHari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);

    for ($i = 1; $i <= $totalHari; $i++) {

        // buat tanggal
        $hari = AbsensiHarian::create([
            'absensi_bulanan_id' => $absensiBulanan->id,
            'tanggal' => "$tahun-$bulan-$i"
        ]);

        // ✅ buat detail untuk setiap karyawan
        foreach ($karyawan as $k) {
            AbsensiDetail::create([
                'absensi_harian_id' => $hari->id,
                'karyawan_id' => $k->id,
                'jam_masuk' => null,
                'jam_pulang' => null,
                'keterangan' => null
            ]);
        }
    }

    return redirect()->route('admin.dashboard');
}

public function destroy($id)
{
    $absensi = AbsensiBulanan::findOrFail($id);

    // otomatis akan hapus data harian dan detail (karena onDelete cascade)
    $absensi->delete();

    return back()->with('success', 'Tabel absensi bulan ini berhasil dihapus beserta semua datanya.');
}
public function showDetail($detail_id)
{
    $detail = AbsensiDetail::with(['karyawan', 'harian'])->findOrFail($detail_id);

    return view('admin.absensi_detail', compact('detail'));
}

public function detailIzin($id)
{
    // Cari data absensi detail berdasarkan ID
    $detail = AbsensiDetail::findOrFail($id);

    // Pastikan data ini memang izin
    if (strtolower($detail->keterangan) !== 'izin') {
        abort(404, 'Halaman ini hanya untuk data izin.');
    }

    return view('admin.absensi_detail_izin', compact('detail'));
}

public function detailSakit($id)
{
    $detail = AbsensiDetail::findOrFail($id);

    // Pastikan data ini memang izin
    if (strtolower($detail->keterangan) !== 'sakit') {
        abort(404, 'Halaman ini hanya untuk data sakit.');
    }

    return view('admin.absensi_detail_sakit', compact('detail'));
}

}
