<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $pengguna = Pengguna::where('username', $credentials['username'])->first();

        if (! $pengguna || ! Hash::check($credentials['password'], $pengguna->password_hash)) {
            return back()->withInput($request->only('username'))
                ->withErrors(['username' => 'Username atau password salah.']);
        }

        if (! $pengguna->status_aktif) {
            return back()->withInput($request->only('username'))
                ->withErrors(['username' => 'Akun Anda sedang dinonaktifkan. Hubungi Admin Posyandu.']);
        }

        Auth::login($pengguna, $request->boolean('remember'));
        $request->session()->regenerate();

        $pengguna->update(['last_login_at' => now()]);
        AuditLogger::log('pengguna', $pengguna->id_pengguna, 'LOGIN', null, ['username' => $pengguna->username], $pengguna->id_pengguna);

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        $id = Auth::id();
        if ($id) {
            AuditLogger::log('pengguna', $id, 'LOGOUT', null, null, $id);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('sukses', 'Anda telah keluar dari sistem.');
    }

    public function profil()
    {
        $pengguna = Auth::user()->load('kader');
        return view('auth.profil', compact('pengguna'));
    }

    public function updateProfil(Request $request)
    {
        $pengguna = Auth::user();
        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'password_lama' => ['nullable', 'string'],
            'password_baru' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $lama = ['nama_lengkap' => $pengguna->nama_lengkap];
        $pengguna->nama_lengkap = $data['nama_lengkap'];

        if (! empty($data['password_baru'])) {
            if (empty($data['password_lama']) || ! Hash::check($data['password_lama'], $pengguna->password_hash)) {
                return back()->withErrors(['password_lama' => 'Password lama tidak sesuai.']);
            }
            $pengguna->password_hash = Hash::make($data['password_baru']);
        }

        $pengguna->save();
        AuditLogger::log('pengguna', $pengguna->id_pengguna, 'UPDATE', $lama, ['nama_lengkap' => $pengguna->nama_lengkap]);

        return back()->with('sukses', 'Profil berhasil diperbarui.');
    }
}
