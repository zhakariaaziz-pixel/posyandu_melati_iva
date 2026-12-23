@extends('layouts.app')
@section('title', 'Laporan & Ekspor')
@section('header', 'Laporan & Ekspor Data')
@section('subheader', 'Unduh laporan operasional Posyandu dalam format PDF atau Excel (CSV UTF-8)')

@section('content')
<div class="card p-5 mb-5">
    <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
        <div>
            <label class="label-field">Jenis Laporan</label>
            <select name="jenis" class="input-field">
                <option value="bulanan" @selected($jenis === 'bulanan')>Laporan Kunjungan Bulanan</option>
                <option value="peserta" @selected($jenis === 'peserta')>Laporan Data Peserta</option>
                <option value="bayi_balita" @selected($jenis === 'bayi_balita')>Pemeriksaan Bayi &amp; Balita</option>
                <option value="ibu_hamil" @selected($jenis === 'ibu_hamil')>Pemeriksaan Ibu Hamil</option>
                <option value="lansia" @selected($jenis === 'lansia')>Pemeriksaan Lansia</option>
                <option value="imunisasi" @selected($jenis === 'imunisasi')>Pelayanan Imunisasi</option>
            </select>
        </div>
        <div>
            <label class="label-field">Periode Bulan</label>
            <input type="month" name="periode" value="{{ $periode }}" class="input-field">
        </div>
        <div>
            <label class="label-field">Filter Kategori</label>
            <select name="kategori" class="input-field">
                <option value="">Semua</option>
                @foreach($kategoriList as $kat)
                    <option value="{{ $kat->id_kategori }}" @selected($kategori == $kat->id_kategori)>{{ $kat->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-primary">Tampilkan</button>
        <div class="flex gap-2">
            <a href="{{ route('laporan.pdf', request()->query()) }}" class="btn-secondary flex-1 text-xs">PDF</a>
            <a href="{{ route('laporan.excel', request()->query()) }}" class="btn-secondary flex-1 text-xs">Excel (CSV)</a>
        </div>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap justify-between gap-2 items-center">
        <div>
            <h2 class="text-sm font-bold text-slate-900">{{ $judul }}</h2>
            <p class="text-xs text-slate-500">Periode: {{ $periode }} · Total baris: {{ count($rows) }}</p>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 text-left">
                <tr>
                    @foreach($headers as $h)
                        <th class="px-4 py-3 whitespace-nowrap">{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($rows as $row)
                    <tr class="hover:bg-slate-50">
                        @foreach($row as $cell)
                            <td class="px-4 py-2.5 whitespace-nowrap">{{ $cell }}</td>
                        @endforeach
                    </tr>
                @empty
                    <tr><td colspan="{{ count($headers) }}" class="px-4 py-10 text-center text-slate-400">Tidak ada data untuk periode/filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
