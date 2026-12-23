@extends('layouts.app')
@section('title', 'Riwayat Pemeriksaan')
@section('header', 'Pemeriksaan & Kunjungan')
@section('subheader', 'Seluruh catatan pemeriksaan tersimpan permanen per tanggal kunjungan')

@section('content')
<div class="card p-4 mb-5">
    <form method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
        <div>
            <label class="label-field">Cari Peserta</label>
            <input type="text" name="q" value="{{ request('q') }}" class="input-field" placeholder="Nama atau ID peserta...">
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
            <label class="label-field">Bulan Kunjungan</label>
            <input type="month" name="bulan" value="{{ request('bulan') }}" class="input-field">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-primary flex-1">Filter</button>
            <a href="{{ route('pemeriksaan.index') }}" class="btn-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="flex justify-between items-center mb-4">
    <div class="text-xs text-slate-600">Total catatan: <strong>{{ $kunjungan->total() }}</strong></div>
    <a href="{{ route('pemeriksaan.create') }}" class="btn-primary">+ Catat Pemeriksaan</a>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs text-slate-600 text-left">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Peserta</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Ringkasan Hasil</th>
                    <th class="px-4 py-3">Rujukan</th>
                    <th class="px-4 py-3">Kader</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($kunjungan as $k)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 text-xs whitespace-nowrap">{{ $k->tanggal_kunjungan->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('peserta.show', $k->id_peserta) }}" class="font-semibold text-melati-700 hover:underline">{{ $k->peserta->nama_lengkap }}</a>
                            <div class="text-[11px] font-mono text-slate-500">{{ $k->peserta->nomor_identitas_peserta }}</div>
                        </td>
                        <td class="px-4 py-3"><span class="badge bg-melati-50 text-melati-700">{{ $k->kategori->nama_kategori }}</span></td>
                        <td class="px-4 py-3 text-xs text-slate-700">
                            @if($k->pemeriksaanBayiBalita)
                                BB {{ $k->pemeriksaanBayiBalita->berat_badan_kg }} kg · PB/TB {{ $k->pemeriksaanBayiBalita->panjang_tinggi_badan_cm }} cm ({{ $k->pemeriksaanBayiBalita->status_bb_pb_tb ?? '-' }})
                            @elseif($k->pemeriksaanIbuHamil)
                                UK {{ $k->pemeriksaanIbuHamil->usia_kehamilan_minggu }} mgg · BB {{ $k->pemeriksaanIbuHamil->berat_badan_kg }} kg · Risiko: {{ $k->pemeriksaanIbuHamil->status_risiko_kehamilan ?? '-' }}
                            @elseif($k->pemeriksaanLansia)
                                IMT {{ $k->pemeriksaanLansia->imt ?? '-' }} · TD {{ $k->pemeriksaanLansia->tekanan_darah_sistolik ?? '-' }}/{{ $k->pemeriksaanLansia->tekanan_darah_diastolik ?? '-' }}
                                @if($k->pemeriksaanIndera) · Indera ✓ @endif
                                @if($k->skriningPuma) · PUMA {{ $k->skriningPuma->total_skor_puma }} @endif
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($k->rujukan->count())
                                <span class="badge bg-rose-50 text-rose-700">{{ $k->rujukan->count() }} Rujukan</span>
                            @else
                                <span class="text-xs text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600">{{ $k->kaderPencatat?->nama_kader ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-sm text-slate-400">Belum ada catatan pemeriksaan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-slate-100">{{ $kunjungan->links() }}</div>
</div>
@endsection
