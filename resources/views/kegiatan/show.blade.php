@extends('layouts.app')
@section('title', $kegiatan->nama_acara)
@section('header', $kegiatan->nama_acara)
@section('subheader', $kegiatan->tanggal_kegiatan->format('d/m/Y') . ' · ' . ($kegiatan->lokasi ?: 'Balai Posyandu'))

@section('content')
<div class="mb-4"><a href="{{ route('kegiatan.index') }}" class="text-xs font-semibold text-melati-700 hover:underline">&larr; Kembali ke Jadwal Kegiatan</a></div>

<div class="card p-5 mb-6">
    <form method="POST" action="{{ route('kegiatan.update', $kegiatan->id_jadwal) }}" class="grid md:grid-cols-4 gap-3 items-end">
        @csrf @method('PUT')
        <div>
            <label class="label-field">Status Pelaksanaan</label>
            <select name="status_pelaksanaan" class="input-field">
                @foreach(['terjadwal','berlangsung','selesai','dibatalkan'] as $st)
                    <option value="{{ $st }}" @selected($kegiatan->status_pelaksanaan === $st)>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="label-field">Catatan Kegiatan</label>
            <input type="text" name="catatan_kegiatan" value="{{ $kegiatan->catatan_kegiatan }}" class="input-field">
        </div>
        <button type="submit" class="btn-primary">Perbarui Status</button>
    </form>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    {{-- Kehadiran Peserta --}}
    <div class="card p-5">
        <h2 class="text-sm font-bold text-slate-900 mb-3">Daftar Hadir Peserta ({{ $kegiatan->kehadiranPeserta->count() }})</h2>
        <form method="POST" action="{{ route('kegiatan.hadir_peserta', $kegiatan->id_jadwal) }}" class="grid sm:grid-cols-2 gap-2.5 pb-4 mb-4 border-b border-slate-100">
            @csrf
            <div class="sm:col-span-2">
                <select name="id_peserta" required class="input-field">
                    <option value="">-- Pilih Peserta --</option>
                    @foreach($pesertaList as $p)
                        <option value="{{ $p->id_peserta }}">{{ $p->nama_lengkap }} ({{ $p->kategori->nama_kategori }})</option>
                    @endforeach
                </select>
            </div>
            <select name="status_hadir" class="input-field">
                <option value="hadir">Hadir</option><option value="izin">Izin</option><option value="sakit">Sakit</option><option value="tidak_hadir">Tidak Hadir</option>
            </select>
            <label class="flex items-center gap-2 text-xs text-slate-700 px-2"><input type="checkbox" name="tanda_tangan" value="1" checked class="rounded text-melati-700"> Sudah TTD</label>
            <input type="text" name="keterangan" class="input-field sm:col-span-2" placeholder="Keterangan (opsional)">
            <button type="submit" class="btn-primary sm:col-span-2">+ Catat Hadir Peserta</button>
        </form>
        <div class="space-y-2 max-h-80 overflow-y-auto">
            @forelse($kegiatan->kehadiranPeserta as $kp)
                <div class="flex items-center justify-between text-xs p-2.5 rounded-lg bg-slate-50">
                    <div><strong>{{ $kp->peserta->nama_lengkap }}</strong> <span class="text-slate-500">({{ $kp->peserta->kategori->nama_kategori }})</span></div>
                    <span class="badge bg-emerald-50 text-emerald-700">{{ ucfirst($kp->status_hadir) }}{{ $kp->tanda_tangan ? ' · TTD' : '' }}</span>
                </div>
            @empty
                <div class="text-xs text-slate-400">Belum ada peserta tercatat.</div>
            @endforelse
        </div>
    </div>

    {{-- Kehadiran Kader --}}
    <div class="card p-5">
        <h2 class="text-sm font-bold text-slate-900 mb-3">Daftar Hadir Kader ({{ $kegiatan->kehadiranKader->count() }})</h2>
        <form method="POST" action="{{ route('kegiatan.hadir_kader', $kegiatan->id_jadwal) }}" class="grid sm:grid-cols-2 gap-2.5 pb-4 mb-4 border-b border-slate-100">
            @csrf
            <div class="sm:col-span-2">
                <select name="id_kader" required class="input-field">
                    <option value="">-- Pilih Kader --</option>
                    @foreach($kaderList as $kd)
                        <option value="{{ $kd->id_kader }}">{{ $kd->nama_kader }}</option>
                    @endforeach
                </select>
            </div>
            <select name="status_hadir" class="input-field">
                <option value="hadir">Hadir</option><option value="izin">Izin</option><option value="sakit">Sakit</option><option value="tidak_hadir">Tidak Hadir</option>
            </select>
            <input type="text" name="tugas_meja" class="input-field" placeholder="Tugas meja (cth: Langkah 1)">
            <button type="submit" class="btn-primary sm:col-span-2">+ Catat Hadir Kader</button>
        </form>
        <div class="space-y-2 max-h-80 overflow-y-auto">
            @forelse($kegiatan->kehadiranKader as $kk)
                <div class="flex items-center justify-between text-xs p-2.5 rounded-lg bg-slate-50">
                    <div><strong>{{ $kk->kader->nama_kader }}</strong> <span class="text-slate-500">{{ $kk->tugas_meja ? '· '.$kk->tugas_meja : '' }}</span></div>
                    <span class="badge bg-melati-50 text-melati-700">{{ ucfirst($kk->status_hadir) }}</span>
                </div>
            @empty
                <div class="text-xs text-slate-400">Belum ada kader tercatat.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
