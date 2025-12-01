<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\AbsensiDetail;
use Illuminate\Support\Facades\Hash;

class KaryawanController extends Controller
{
    public function formHadir($id)
{
    $detail = AbsensiDetail::findOrFail($id);
    return view('karyawan.form_hadir', compact('detail'));
}
public function submitHadir(Request $request, $id)
{
    $detail = AbsensiDetail::findOrFail($id);

    // Cegah karyawan lain mengisi absen milik orang lain
    if ($detail->karyawan_id != session('user')->id) {
        abort(403);
    }

    // Validasi input
    $request->validate([
        'img' => 'required|image|mimes:jpg,jpeg,png',
        'deskripsi' => 'required|string|max:255',
    ]);

    // Upload bukti hadir
    $path = null;
    if ($request->hasFile('img')) {
        $file = $request->file('img');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('assets/img/buktimasuk'), $filename);
        $path = 'assets/img/buktimasuk/' . $filename;
    }

    // Ambil jam masuk
    $jamMasuk = now()->format('H:i');

    // Hitung uang makan
    // <= 08:00 = 50000, lewat sedikit pun 25000
    $uangMakan = ($jamMasuk <= '08:00') ? 50000 : 25000;

    // Update data absensi
    $detail->update([
        'jam_masuk'       => $jamMasuk,
        'bukti_masuk'     => $path,
        'deskripsi_masuk' => $request->deskripsi,
        'keterangan'      => 'Hadir',
        'uang_makan'      => $uangMakan,
    ]);

    return redirect()->route('karyawan.dashboard')
        ->with('success', 'Absen hadir berhasil dicatat!');
}



public function formPulang($detail_id)
{
    $detail = AbsensiDetail::findOrFail($detail_id);

    // keamanan
    if ($detail->karyawan_id != session('user')->id) {
        abort(403);
    }

    return view('karyawan.form_pulang', compact('detail'));
}

public function submitPulang(Request $request, $detail_id)
{
    $detail = AbsensiDetail::findOrFail($detail_id);

    if ($detail->karyawan_id != session('user')->id) {
        abort(403);
    }

    // Validasi
    $request->validate([
        'img' => 'required|image|mimes:jpg,jpeg,png',
        'deskripsi' => 'nullable|string|max:255',
    ]);

    // Upload bukti pulang
    $path = null;
    if ($request->hasFile('img')) {
        $file = $request->file('img');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('assets/img/buktipulang'), $filename);
        $path = 'assets/img/buktipulang/' . $filename;
    }

    // Update detail absensi
    $detail->update([
        'jam_pulang'        => now()->format('H:i'),
        'bukti_pulang'      => $path,
        'deskripsi_pulang'  => $request->deskripsi
    ]);

    return redirect()->route('karyawan.dashboard')->with('success', 'Absen pulang berhasil dicatat!');
}

public function formIzin($id)
{
    $detail = AbsensiDetail::findOrFail($id);

    if ($detail->karyawan_id != session('user')->id) {
        abort(403);
    }

    return view('karyawan.form_izin', compact('detail'));
}

public function submitIzin(Request $request, $id)
{
    $detail = AbsensiDetail::findOrFail($id);

    if ($detail->karyawan_id != session('user')->id) {
        abort(403);
    }

    // Validasi
    $request->validate([
        'izin' => 'required|string|max:255',
        'deskripsi_izin' => 'required|string',
    ]);

    // Update data izin
    $detail->update([
        'jam_masuk' => null,
        'jam_pulang' => null,
        'keterangan' => 'Izin',
        'izin' => $request->izin,
        'deskripsi_izin' => $request->deskripsi_izin,
        'uang_makan' => 0,
    ]);

    return redirect()->route('karyawan.dashboard')
        ->with('success', 'Izin berhasil dicatat!');
}

public function formSakit($id)
{
    $detail = AbsensiDetail::findOrFail($id);

    if ($detail->karyawan_id != session('user')->id) {
        abort(403);
    }

    return view('karyawan.form_sakit', compact('detail'));
}

public function submitSakit(Request $request, $id)
{
    $detail = AbsensiDetail::findOrFail($id);

    // Cek keamanan
    if ($detail->karyawan_id != session('user')->id) {
        abort(403);
    }

    // Validasi data
    $request->validate([
        'img'        => 'required|image|mimes:jpg,jpeg,png',
        'deskripsi' => 'required|string|max:255',
    ]);

    // Upload file bukti sakit
    $path = null;
    if ($request->hasFile('img')) {
        $file = $request->file('img');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('assets/img/buktisakit'), $filename);
        $path = 'assets/img/buktisakit/' . $filename;
    }

    // Update kehadiran menjadi sakit
    $detail->update([
        'jam_masuk'        => null,
        'jam_pulang'       => null,
        'keterangan'       => 'Sakit',
        'bukti_sakit'      => $path,
        'deskripsi_sakit'  => $request->deskripsi,
        'uang_makan'       => null, // tidak dapat uang makan
    ]);

    return redirect()->route('karyawan.dashboard')
                     ->with('success', 'Data sakit berhasil dicatat!');
}

public function editProfile()
{
    $user = session('user');
    $title = 'Edit Data Anda';
    return view('karyawan.edit_profile', compact('user', 'title'));
}

public function updateProfile(Request $request)
{
    $user = User::findOrFail(session('user')->id);

    $request->validate([
        'password' => 'nullable|min:6',
        'img' => 'nullable|image|mimes:jpg,jpeg,png'
    ]);

    // FOTO PROFIL
    if ($request->hasFile('img')) {
        $file = $request->file('img');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('assets/img/profile'), $filename);
        $user->img = 'assets/img/profile/' . $filename;
    }

    // PASSWORD
    if ($request->password) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    // Update session
    session(['user' => $user]);

    return redirect()->route('karyawan.profile')
                     ->with('success', 'Profil berhasil diperbarui.');
}


}
