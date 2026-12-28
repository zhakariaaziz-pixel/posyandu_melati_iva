<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Kader;
use App\Models\Pengguna;
use App\Models\SinkronisasiData;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    public function index()
    {
        $penggunaList = Pengguna::with('kader')->orderBy('peran')->orderBy('username')->get();
        return view('pengguna.index', compact('penggunaList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('pengguna', 'username')],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:8'],
            'peran' => ['required', Rule::in(['admin', 'kader'])],
            'jabatan' => ['nullable', 'string', 'max:50'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'jenis_kelamin' => ['nullable', Rule::in(['L', 'P'])],
        ]);

        $pengguna = Pengguna::create([
            'username' => $data['username'],
            'nama_lengkap' => $data['nama_lengkap'],
            'password_hash' => Hash::make($data['password']),
            'peran' => $data['peran'],
            'status_aktif' => true,
        ]);

        if ($data['peran'] === 'kader') {
            $urut = Kader::withTrashed()->count() + 1;
            Kader::create([
                'id_pengguna' => $pengguna->id_pengguna,
                'kode_kader' => 'KDR-' . str_pad((string) $urut, 3, '0', STR_PAD_LEFT),
                'nama_kader' => $data['nama_lengkap'],
                'jenis_kelamin' => $data['jenis_kelamin'] ?? null,
                'no_hp' => $data['no_hp'] ?? null,
                'jabatan' => $data['jabatan'] ?? 'Kader Posyandu',
                'tanggal_bergabung' => now()->toDateString(),
                'status_aktif' => true,
            ]);
        }

        AuditLogger::log('pengguna', $pengguna->id_pengguna, 'INSERT', null, ['username' => $pengguna->username, 'peran' => $pengguna->peran]);

        return back()->with('sukses', "Akun {$pengguna->username} berhasil dibuat.");
    }

    public function update(Request $request, Pengguna $pengguna)
    {
        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'peran' => ['required', Rule::in(['admin', 'kader'])],
            'password_baru' => ['nullable', 'string', 'min:8'],
            'jabatan' => ['nullable', 'string', 'max:50'],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ]);

        $lama = ['nama_lengkap' => $pengguna->nama_lengkap, 'peran' => $pengguna->peran];
        $pengguna->nama_lengkap = $data['nama_lengkap'];
        $pengguna->peran = ($pengguna->id_pengguna === Auth::id()) ? $pengguna->peran : $data['peran'];
        $passwordDireset = false;
        if (! empty($data['password_baru'])) {
            $pengguna->password_hash = Hash::make($data['password_baru']);
            $passwordDireset = true;
        }
        $pengguna->save();

        if ($pengguna->kader) {
            $pengguna->kader->update([
                'nama_kader' => $data['nama_lengkap'],
                'jabatan' => $data['jabatan'] ?? $pengguna->kader->jabatan,
                'no_hp' => $data['no_hp'] ?? $pengguna->kader->no_hp,
            ]);
        }

        AuditLogger::log('pengguna', $pengguna->id_pengguna, 'UPDATE', $lama, [
            'nama_lengkap' => $pengguna->nama_lengkap,
            'peran' => $pengguna->peran,
            'password_direset' => $passwordDireset,
        ]);

        $pesan = $passwordDireset
            ? "Akun {$pengguna->username} diperbarui dan password berhasil direset."
            : "Akun {$pengguna->username} berhasil diperbarui.";

        return back()->with('sukses', $pesan);
    }

    public function toggleAktif(Pengguna $pengguna)
    {
        if ($pengguna->id_pengguna === Auth::id()) {
            return back()->withErrors(['akun' => 'Anda tidak dapat menonaktifkan akun sendiri.']);
        }

        $lama = ['status_aktif' => $pengguna->status_aktif];
        $pengguna->status_aktif = ! $pengguna->status_aktif;
        $pengguna->save();

        if ($pengguna->kader) {
            $pengguna->kader->update(['status_aktif' => $pengguna->status_aktif]);
        }

        AuditLogger::log('pengguna', $pengguna->id_pengguna, 'UPDATE', $lama, ['status_aktif' => $pengguna->status_aktif]);

        return back()->with('sukses', 'Status akun berhasil diubah.');
    }

    public function auditLog()
    {
        $logs = AuditLog::with('pengguna')->orderByDesc('waktu_aksi')->paginate(25);
        return view('pengguna.audit', compact('logs'));
    }

    public function sinkronisasiLog()
    {
        $items = SinkronisasiData::with('pengguna')->orderByDesc('created_at')->paginate(25);
        return view('pengguna.sinkronisasi', compact('items'));
    }
}
