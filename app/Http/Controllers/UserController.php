<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index() {
        $title = 'Admin Data User';
        $users = User::all();
        return view('admin.datauser', compact('title','users'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.useredit', compact('user'));
    }
    // Hapus user
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return back()->with('success', 'User berhasil dihapus!');
    }
    public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'name'      => 'required|string|max:255',
        'username'  => 'required|string|max:255|unique:users,username,' . $user->id,
        'password'  => 'nullable|string|min:6',
        'role'      => 'required|in:admin,karyawan',
        'img'       => 'nullable|image|mimes:jpg,jpeg,png',
    ]);

    // Upload foto baru jika ada
    if ($request->hasFile('img')) {
        // Hapus foto lama (kecuali kalau default)
        if ($user->img && file_exists(public_path($user->img)) && $user->img != 'assets/img/default.png') {
            unlink(public_path($user->img));
        }

        // Simpan foto baru
        $file = $request->file('img');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('assets/img/profile'), $filename);
        $user->img = 'assets/img/profile/' . $filename;
    }

    // Update field lain
    $user->name = $request->name;
    $user->username = $request->username;
    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }
    $user->role = $request->role;

    $user->save();

    return redirect()->route('user.index')->with('success', 'Data user berhasil diperbarui!');
}
}
