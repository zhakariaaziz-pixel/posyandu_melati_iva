@extends('layouts.app')
@section('title', 'Manajemen Akun')
@section('header', 'Manajemen Akun Pengguna')
@section('subheader', 'Khusus Admin: tambah, perbarui, dan aktifkan/nonaktifkan akun Admin & Kader')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="card p-5">
        <h2 class="text-sm font-bold text-slate-900 mb-3">+ Tambah Akun Baru</h2>
        <form method="POST" action="{{ route('pengguna.store') }}" class="space-y-3">
            @csrf
            <div><label class="label-field">Username *</label><input type="text" name="username" required class="input-field" placeholder="Tanpa spasi"></div>
            <div><label class="label-field">Nama Lengkap *</label><input type="text" name="nama_lengkap" required class="input-field"></div>
            <div><label class="label-field">Password Awal (min. 8 karakter) *</label><input type="password" name="password" required minlength="8" class="input-field"></div>
            <div>
                <label class="label-field">Peran *</label>
                <select name="peran" class="input-field"><option value="kader">Kader Posyandu</option><option value="admin">Admin</option></select>
            </div>
            <div><label class="label-field">Jabatan (untuk kader)</label><input type="text" name="jabatan" class="input-field" placeholder="Contoh: Kader Langkah 1"></div>
            <div><label class="label-field">No. HP (untuk kader)</label><input type="text" name="no_hp" class="input-field"></div>
            <button type="submit" class="btn-primary w-full">Buat Akun</button>
        </form>
    </div>

    <div class="card overflow-hidden lg:col-span-2">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs text-slate-600 text-left">
                    <tr><th class="px-4 py-3">Username</th><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Peran</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($penggunaList as $u)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs">{{ $u->username }}</td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-xs">{{ $u->nama_lengkap }}</div>
                                @if($u->kader)<div class="text-[11px] text-slate-500">{{ $u->kader->kode_kader }} · {{ $u->kader->jabatan }}</div>@endif
                            </td>
                            <td class="px-4 py-3"><span class="badge {{ $u->peran === 'admin' ? 'bg-amberwarm-50 text-amberwarm-600' : 'bg-melati-50 text-melati-700' }}">{{ ucfirst($u->peran) }}</span></td>
                            <td class="px-4 py-3"><span class="badge {{ $u->status_aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">{{ $u->status_aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                @if($u->id_pengguna !== auth()->id())
                                    <form method="POST" action="{{ route('pengguna.toggle', $u->id_pengguna) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="text-xs font-semibold {{ $u->status_aktif ? 'text-rose-600' : 'text-emerald-700' }} hover:underline">
                                            {{ $u->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="text-[11px] text-slate-400">Akun aktif Anda</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
