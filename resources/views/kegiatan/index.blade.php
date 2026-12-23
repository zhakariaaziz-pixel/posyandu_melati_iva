@extends('layouts.app')
@section('title', 'Kegiatan Posyandu')
@section('header', 'Jadwal & Kegiatan Posyandu')
@section('subheader', 'Kelola jadwal bulanan, jenis kegiatan, serta daftar hadir peserta dan kader')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="card p-5">
        <h2 class="text-sm font-bold text-slate-900 mb-3">+ Buat Jadwal Kegiatan</h2>
        <form method="POST" action="{{ route('kegiatan.store') }}" class="space-y-3">
            @csrf
            <div><label class="label-field">Nama Acara *</label><input type="text" name="nama_acara" required class="input-field" placeholder="Posyandu Melati IVA ..."></div>
            <div><label class="label-field">Tanggal *</label><input type="date" name="tanggal_kegiatan" required value="{{ now()->toDateString() }}" class="input-field"></div>
            <div class="grid grid-cols-2 gap-2">
                <div><label class="label-field">Mulai</label><input type="time" name="waktu_mulai" value="08:00" class="input-field"></div>
                <div><label class="label-field">Selesai</label><input type="time" name="waktu_selesai" value="11:30" class="input-field"></div>
            </div>
            <div><label class="label-field">Lokasi</label><input type="text" name="lokasi" class="input-field" placeholder="Balai Posyandu Melati IVA"></div>
            <div>
                <label class="label-field">Status</label>
                <select name="status_pelaksanaan" class="input-field">
                    <option value="terjadwal">Terjadwal</option>
                    <option value="berlangsung">Berlangsung</option>
                    <option value="selesai">Selesai</option>
                    <option value="dibatalkan">Dibatalkan</option>
                </select>
            </div>
            <div>
                <div class="label-field">Jenis Kegiatan</div>
                <div class="space-y-1 text-xs max-h-40 overflow-y-auto border border-slate-200 rounded-lg p-2.5">
                    @foreach($jenisKegiatanList as $jk)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="jenis_kegiatan_ids[]" value="{{ $jk->id_jenis_kegiatan }}" class="rounded text-melati-700">
                            {{ $jk->nama_kegiatan }}
                        </label>
                    @endforeach
                </div>
            </div>
            <div><label class="label-field">Catatan</label><textarea name="catatan_kegiatan" rows="2" class="input-field"></textarea></div>
            <button type="submit" class="btn-primary w-full">Simpan Jadwal</button>
        </form>
    </div>

    <div class="lg:col-span-2 space-y-3">
        @forelse($jadwal as $j)
            <a href="{{ route('kegiatan.show', $j->id_jadwal) }}" class="card p-5 block hover:border-melati-500 transition">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <div class="font-bold text-slate-900">{{ $j->nama_acara }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">{{ $j->tanggal_kegiatan->format('d/m/Y') }} · {{ $j->lokasi ?: 'Posyandu' }}</div>
                    </div>
                    <span class="badge {{ $j->status_pelaksanaan === 'selesai' ? 'bg-emerald-50 text-emerald-700' : 'bg-melati-50 text-melati-700' }}">{{ ucfirst($j->status_pelaksanaan) }}</span>
                </div>
                <div class="flex flex-wrap gap-1.5 mt-3">
                    @foreach($j->detailKegiatan as $d)
                        <span class="badge bg-slate-100 text-slate-600">{{ $d->jenisKegiatan->nama_kegiatan }}</span>
                    @endforeach
                </div>
                <div class="flex gap-4 text-xs text-slate-600 mt-3 pt-3 border-t border-slate-100">
                    <span>Peserta Hadir: <strong>{{ $j->kehadiran_peserta_count }}</strong></span>
                    <span>Kader Hadir: <strong>{{ $j->kehadiran_kader_count }}</strong></span>
                    <span>Kunjungan: <strong>{{ $j->kunjungan_count }}</strong></span>
                </div>
            </a>
        @empty
            <div class="card p-10 text-center text-sm text-slate-400">Belum ada jadwal kegiatan Posyandu.</div>
        @endforelse
        <div>{{ $jadwal->links() }}</div>
    </div>
</div>
@endsection
