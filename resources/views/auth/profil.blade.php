@extends('layouts.app')
@section('title', 'Profil Saya')
@section('header', 'Pengaturan Profil')
@section('subheader', 'Perbarui nama tampilan dan password akun Anda')

@section('content')
<div class="max-w-xl">
    <div class="card p-6">
        <div class="flex items-center gap-4 pb-5 mb-5 border-b border-slate-100">
            <div class="w-12 h-12 rounded-full bg-melati-700 text-white flex items-center justify-center text-lg font-bold">
                {{ strtoupper(substr($pengguna->nama_lengkap, 0, 1)) }}
            </div>
            <div>
                <div class="font-bold text-slate-900">{{ $pengguna->nama_lengkap }}</div>
                <div class="text-xs text-slate-500">Username: <code>{{ $pengguna->username }}</code> · Peran: <span class="capitalize font-medium text-melati-700">{{ $pengguna->peran }}</span></div>
                @if($pengguna->kader)
                    <div class="text-xs text-slate-500">Kode Kader: {{ $pengguna->kader->kode_kader }} · {{ $pengguna->kader->jabatan }}</div>
                @endif
            </div>
        </div>

        <form method="POST" action="{{ route('profil.update') }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="label-field">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $pengguna->nama_lengkap) }}" required class="input-field">
            </div>
            <div class="pt-3 border-t border-slate-100">
                <div class="text-xs font-semibold text-slate-700 mb-3">Ganti Password (opsional)</div>
                <div class="space-y-3">
                    <div>
                        <label class="label-field">Password Lama</label>
                        <input type="password" name="password_lama" class="input-field">
                    </div>
                    <div>
                        <label class="label-field">Password Baru (min. 8 karakter)</label>
                        <input type="password" name="password_baru" class="input-field">
                    </div>
                    <div>
                        <label class="label-field">Konfirmasi Password Baru</label>
                        <input type="password" name="password_baru_confirmation" class="input-field">
                    </div>
                </div>
            </div>
            <button type="submit" class="btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection
