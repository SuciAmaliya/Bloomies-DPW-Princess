<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('user_id')) {
            return redirect('/');
        }

        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            session([
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_role' => $user->role,
            ]);

            return redirect('/');
        }

        return back()->with('error', 'Email atau password salah.');
    }

    public function showRegister()
    {
        if (session('user_id')) {
            return redirect('/');
        }

        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'no_hp' => 'required|max:20',
            'alamat' => 'required',
            'password' => 'required|min:6',
            'password_confirmation' => 'required',
        ]);

        if ($request->password !== $request->password_confirmation) {
            return back()->withErrors([
                'password_confirmation' => 'Konfirmasi password tidak cocok!',
            ])->withInput();
        }

        // Simpan ke tabel users
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = 'user';
        $user->save();

        // Raw SQL sesuai contoh Pertemuan 9 (sementara, sebelum Pelanggan.php Delphia masuk)
        DB::insert(
            'INSERT INTO mst_pelanggan (user_id, nama_pelanggan, no_hp, alamat, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())',
            [$user->id, $request->name, $request->no_hp, $request->alamat]
        );

        return redirect('/login')->with('success', 'Akun berhasil dibuat, silakan login.');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda telah berhasil logout.');
    }
}