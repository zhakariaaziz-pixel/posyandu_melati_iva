@extends('layouts.app')
@section('title', 'Data Peserta')
@section('header', 'Data Peserta')
@section('subheader', 'Kelola peserta kategori Bayi, Balita, Ibu Hamil, dan Lansia')

@section('content')
<div class="card p-4 mb-5">
    <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
        <div class="lg:col-span-2">
            <label class="label-field">Cari Peserta</label>
            <input type="text" name="q" value="{{ request('q') }}" class="input-field" placeholder="Nama, ID Peserta, NIK, atau Nama Orang Tua...">
        </div>
        <div>
            <label class="label-field">Kategori</label>
            <select name="kategori" class="input-field">
                <option value="">Semua Kategori</option>
                @foreach ($kategoriList as $kat)
                    <option value="{{ $kat->id_kategori }}" @selected(request('kategori') == $kat->id_kategori)>{{ $kat->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label-field">Status</label>
            <select name="status" class="input-field">
                <option value="">Semua Status</option>
                @foreach (['aktif', 'pindah', 'meninggal', 'nonaktif'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-primary flex-1">Filter</button>
            <a href="{{ route('peserta.index') }}" class="btn-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="flex flex-wrap items-center justify-between gap-2 mb-4">
    <div class="text-xs text-slate-600">Menampilkan <strong>{{ $peserta->total() }}</strong> peserta</div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('peserta.arsip') }}" class="btn-secondary">Arsip Nonaktif ({{ $jumlahArsip ?? 0 }})</a>
        <a href="{{ route('peserta.create') }}" class="btn-primary">+ Tambah Peserta</a>
    </div>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs text-slate-600 text-left">
                <tr>
                    <th class="px-4 py-3">ID Peserta</th>
                    <th class="px-4 py-3">Nama Lengkap</th>
                    <th class="px-4 py-3">NIK</th>
                    <th class="px-4 py-3">L/P &amp; Umur</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($peserta as $p)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-mono text-xs text-slate-600 whitespace-nowrap">{{ $p->nomor_identitas_peserta }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('peserta.show', $p->id_peserta) }}" class="font-semibold text-melati-700 hover:underline">{{ $p->nama_lengkap }}</a>
                            @if($p->nama_orang_tua_wali)
                                <div class="text-[11px] text-slate-500">Ortu/Wali: {{ $p->nama_orang_tua_wali }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-slate-500 whitespace-nowrap">{{ $p->nik_masked }}</td>
                        <td class="px-4 py-3 text-xs text-slate-700 whitespace-nowrap">
                            {{ $p->jenis_kelamin }} ·
                            @if(in_array($p->kategori->kode_kategori, ['BAYI', 'BALITA']))
                                {{ $p->umur_bulan }} bln
                            @else
                                {{ $p->umur_tahun }} thn
                            @endif
                        </td>
                        <td class="px-4 py-3"><span class="badge bg-melati-50 text-melati-700">{{ $p->kategori->nama_kategori }}</span></td>
                        <td class="px-4 py-3">
                            <span class="badge {{ $p->status_peserta === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ ucfirst($p->status_peserta) }}</span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                            <a href="{{ route('peserta.show', $p->id_peserta) }}" class="text-xs font-semibold text-melati-700 hover:underline">Detail</a>
                            <a href="{{ route('peserta.edit', $p->id_peserta) }}" class="text-xs font-semibold text-slate-600 hover:underline ml-2">Edit</a>
                            <a href="{{ route('pemeriksaan.create', ['peserta' => $p->id_peserta]) }}" class="text-xs font-semibold text-amberwarm-600 hover:underline ml-2">Periksa</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-sm text-slate-400">Belum ada data peserta yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-slate-100">{{ $peserta->links() }}</div>
</div>
@endsection
