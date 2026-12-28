@extends('layouts.app')
@section('title', 'Arsip Peserta Nonaktif')
@section('header', 'Arsip Peserta Nonaktif')
@section('subheader', 'Daftar peserta yang dinonaktifkan — seluruh riwayat pemeriksaan tetap tersimpan aman')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <a href="{{ route('peserta.index') }}" class="text-xs font-semibold text-melati-700 hover:underline">&larr; Kembali ke Data Peserta Aktif</a>
    <form method="GET" class="flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="input-field w-56" placeholder="Cari nama / ID / NIK...">
        <button type="submit" class="btn-secondary">Cari</button>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs text-slate-600 text-left">
                <tr>
                    <th class="px-4 py-3">ID Peserta</th>
                    <th class="px-4 py-3">Nama Lengkap</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Riwayat Kunjungan</th>
                    <th class="px-4 py-3">Dinonaktifkan</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($arsip as $p)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-mono text-xs text-slate-500 whitespace-nowrap">{{ $p->nomor_identitas_peserta }}</td>
                        <td class="px-4 py-3">
                            <div class="font-semibold text-slate-800">{{ $p->nama_lengkap }}</div>
                            <div class="text-[11px] font-mono text-slate-400">NIK: {{ $p->nik_masked }}</div>
                        </td>
                        <td class="px-4 py-3"><span class="badge bg-slate-100 text-slate-600">{{ $p->kategori->nama_kategori }}</span></td>
                        <td class="px-4 py-3 text-xs text-slate-700"><strong>{{ $p->kunjungan_count }}</strong> kunjungan tersimpan</td>
                        <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $p->deleted_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <form method="POST" action="{{ route('peserta.restore', $p->id_peserta) }}" class="inline" onsubmit="return confirm('Pulihkan peserta {{ $p->nama_lengkap }} agar aktif kembali?')">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn-primary py-1.5 px-3 text-xs">Pulihkan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-sm text-slate-400">Tidak ada peserta di arsip nonaktif.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-slate-100">{{ $arsip->links() }}</div>
</div>
@endsection
