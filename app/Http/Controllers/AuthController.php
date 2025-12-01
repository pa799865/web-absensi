<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\AbsensiBulanan;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm() {
        return view('auth.login');
    }
    
    public function login(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('username', $request->username)->first(); // hanif1

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Username atau password salah');
        }

        $request->session()->put('user', $user); 
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard', compact('user'))->with('success','Login Berhasil!');
        } else {
            return redirect()->route('karyawan.dashboard', compact('user'))->with('success','Login Berhasil!');;
        }
    }

     public function create()
    {
        return view('admin.tambahuser');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'username'  => 'required|string|max:255|unique:users,username',
            'password'  => 'required|string|min:6',
            'role'      => 'required|in:admin,karyawan',
            'img'       => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        // Upload foto profil jika ada
        $imgPath = null;
        if ($request->hasFile('img')) {
            $file = $request->file('img');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/profile'), $filename);
            $imgPath = 'assets/img/profile/' . $filename;
        }

        // Simpan ke database
        User::create([
            'name'      => $request->name,
            'username'  => $request->username,
            'password'  => Hash::make($request->password),
            'role'      => $request->role,
            'img'       => $imgPath ?? 'assets/img/default.png',
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'User baru berhasil ditambahkan!');
    }
    public function logout(Request $request)
    {
        $request->session()->forget('user');
        return redirect()->route('login');
    }
    
}
