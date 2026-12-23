@extends('layouts.app')
@section('title', $peserta->nama_lengkap)
@section('header', $peserta->nama_lengkap)
@section('subheader', $peserta->nomor_identitas_peserta . ' · ' . $peserta->kategori->nama_kategori)

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <a href="{{ route('peserta.index') }}" class="text-xs font-semibold text-melati-700 hover:underline">&larr; Kembali ke Data Peserta</a>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('pemeriksaan.create', ['peserta' => $peserta->id_peserta]) }}" class="btn-primary">+ Catat Pemeriksaan</a>
        <a href="{{ route('peserta.edit', $peserta->id_peserta) }}" class="btn-secondary">Edit Data</a>
        <form method="POST" action="{{ route('peserta.destroy', $peserta->id_peserta) }}" onsubmit="return confirm('Nonaktifkan peserta ini? Seluruh riwayat pemeriksaan tetap aman tersimpan dan tidak akan dihapus.')">
            @csrf @method('DELETE')
            <button type="submit" class="btn-danger">Nonaktifkan</button>
        </form>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6 mb-6">
    <div class="card p-5 space-y-3 text-sm">
        <h2 class="text-sm font-bold text-slate-900 pb-2 border-b border-slate-100">Biodata Peserta</h2>
        <div class="flex justify-between"><span class="text-slate-500">ID Peserta</span><span class="font-mono text-xs">{{ $peserta->nomor_identitas_peserta }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">NIK</span><span class="font-mono text-xs">{{ $peserta->nik_masked }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Jenis Kelamin</span><span>{{ $peserta->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Tanggal Lahir</span><span>{{ $peserta->tanggal_lahir->format('d/m/Y') }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Usia Sekarang</span><span>{{ in_array($peserta->kategori->kode_kategori, ['BAYI','BALITA']) ? $peserta->umur_bulan.' bulan' : $peserta->umur_tahun.' tahun' }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Status</span><span class="badge bg-emerald-50 text-emerald-700">{{ ucfirst($peserta->status_peserta) }}</span></div>
        @if($peserta->nama_orang_tua_wali)
            <div class="pt-2 border-t border-slate-100"><div class="text-xs text-slate-500">Orang Tua / Wali</div><div class="font-medium">{{ $peserta->nama_orang_tua_wali }}</div></div>
        @endif
        <div class="pt-2 border-t border-slate-100">
            <div class="text-xs text-slate-500">Alamat</div>
            <div class="text-xs text-slate-700 mt-0.5">{{ $peserta->alamat ?: '-' }} @if($peserta->rt || $peserta->rw) (RT {{ $peserta->rt }}/RW {{ $peserta->rw }}) @endif {{ $peserta->desa_kelurahan }} {{ $peserta->kecamatan }}</div>
        </div>
        @if($peserta->riwayatPenyakit->count())
            <div class="pt-2 border-t border-slate-100">
                <div class="text-xs text-slate-500 mb-1.5">Riwayat Penyakit</div>
                <div class="flex flex-wrap gap-1.5">
                    @foreach($peserta->riwayatPenyakit as $rp)
                        <span class="badge {{ $rp->sumber_riwayat === 'pribadi' ? 'bg-rose-50 text-rose-700' : 'bg-amberwarm-50 text-amberwarm-600' }}">
                            {{ $rp->jenisPenyakit->nama_penyakit }} ({{ $rp->sumber_riwayat }})
                        </span>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <div class="lg:col-span-2 space-y-6">
        @if($grafikBalita->count() > 0)
            <div class="card p-5">
                <h2 class="text-sm font-bold text-slate-900 mb-3">Grafik Pertumbuhan Berat Badan (kg)</h2>
                <div class="h-56"><canvas id="chartPesertaBalita"></canvas></div>
            </div>
        @endif

        @if($grafikLansia->count() > 0)
            <div class="card p-5">
                <h2 class="text-sm font-bold text-slate-900 mb-3">Grafik Tekanan Darah Lansia (mmHg)</h2>
                <div class="h-56"><canvas id="chartPesertaLansia"></canvas></div>
            </div>
        @endif

        @if($peserta->kategori->kode_kategori === 'BUMIL')
            <div class="card p-5">
                <h2 class="text-sm font-bold text-slate-900 mb-3">Riwayat Episode Kehamilan</h2>
                <div class="space-y-2 mb-4">
                    @forelse($peserta->riwayatKehamilan as $h)
                        <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 flex flex-wrap justify-between gap-2 text-xs">
                            <div>
                                <strong>Kehamilan ke-{{ $h->kehamilan_ke }}</strong>
                                <span class="badge ml-2 {{ $h->status_kehamilan === 'berjalan' ? 'bg-melati-100 text-melati-800' : 'bg-slate-200 text-slate-700' }}">{{ ucfirst($h->status_kehamilan) }}</span>
                                <div class="text-slate-600 mt-1">HPHT: {{ $h->hpht?->format('d/m/Y') ?? '-' }} · HPL: {{ $h->hpl?->format('d/m/Y') ?? '-' }} · {{ $h->pemeriksaan->count() }} pemeriksaan</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-xs text-slate-400">Belum ada episode kehamilan tercatat.</div>
                    @endforelse
                </div>
                <form method="POST" action="{{ route('peserta.kehamilan.store', $peserta->id_peserta) }}" class="pt-3 border-t border-slate-100 grid sm:grid-cols-4 gap-2 items-end">
                    @csrf
                    <div><label class="label-field">HPHT</label><input type="date" name="hpht" class="input-field"></div>
                    <div><label class="label-field">HPL (auto jika kosong)</label><input type="date" name="hpl" class="input-field"></div>
                    <div><label class="label-field">Catatan</label><input type="text" name="catatan_riwayat" class="input-field" placeholder="Keterangan"></div>
                    <button type="submit" class="btn-secondary">+ Episode Baru</button>
                </form>
            </div>
        @endif

        <div class="card p-5">
            <h2 class="text-sm font-bold text-slate-900 mb-3">Riwayat Kunjungan &amp; Pemeriksaan ({{ $peserta->kunjungan->count() }})</h2>
            <div class="space-y-3">
                @forelse($peserta->kunjungan as $k)
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/60">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                            <div class="text-sm font-semibold text-slate-900">{{ $k->tanggal_kunjungan->format('d/m/Y') }} · <span class="text-xs font-normal text-slate-500">{{ ucfirst(str_replace('_', ' ', $k->tempat_layanan)) }}</span></div>
                            <span class="badge bg-melati-50 text-melati-700">{{ $k->kategori->nama_kategori }}</span>
                        </div>
                        @if($k->pemeriksaanBayiBalita)
                            @php $pb = $k->pemeriksaanBayiBalita; @endphp
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs text-slate-700">
                                <div>BB: <strong>{{ $pb->berat_badan_kg ?? '-' }} kg</strong></div>
                                <div>PB/TB: <strong>{{ $pb->panjang_tinggi_badan_cm ?? '-' }} cm</strong></div>
                                <div>LK: <strong>{{ $pb->lingkar_kepala_cm ?? '-' }} cm</strong></div>
                                <div>LiLA: <strong>{{ $pb->lila_cm ?? '-' }} cm</strong></div>
                                <div>Pertumbuhan: <strong>{{ $pb->status_pertumbuhan_bb ?? '-' }}</strong></div>
                                <div>Gizi: <strong>{{ $pb->status_bb_pb_tb ?? '-' }}</strong></div>
                                <div>Perkembangan: <strong>{{ $pb->hasil_perkembangan ?? '-' }}</strong></div>
                                <div>Indikasi TBC: <strong>{{ $pb->indikasi_rujuk_tbc ? 'Rujuk (≥2 gejala)' : 'Normal' }}</strong></div>
                            </div>
                        @endif
                        @if($k->pemeriksaanIbuHamil)
                            @php $ph = $k->pemeriksaanIbuHamil; @endphp
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs text-slate-700">
                                <div>Usia Hamil: <strong>{{ $ph->usia_kehamilan_minggu ?? '-' }} mgg</strong></div>
                                <div>BB: <strong>{{ $ph->berat_badan_kg ?? '-' }} kg</strong></div>
                                <div>TD: <strong>{{ $ph->tekanan_darah_sistolik ?? '-' }}/{{ $ph->tekanan_darah_diastolik ?? '-' }}</strong></div>
                                <div>LiLA: <strong>{{ $ph->lila_cm ?? '-' }} cm</strong></div>
                                <div>TTD: <strong>{{ $ph->konsumsi_ttd ?? '-' }}</strong></div>
                                <div>Risiko: <strong>{{ $ph->status_risiko_kehamilan ?? '-' }}</strong></div>
                            </div>
                        @endif
                        @if($k->pemeriksaanLansia)
                            @php $pl = $k->pemeriksaanLansia; @endphp
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs text-slate-700">
                                <div>BB/TB: <strong>{{ $pl->berat_badan_kg ?? '-' }}/{{ $pl->tinggi_badan_cm ?? '-' }}</strong></div>
                                <div>IMT: <strong>{{ $pl->imt ?? '-' }}</strong></div>
                                <div>TD: <strong>{{ $pl->tekanan_darah_sistolik ?? '-' }}/{{ $pl->tekanan_darah_diastolik ?? '-' }}</strong></div>
                                <div>Gula: <strong>{{ $pl->kadar_gula_darah_mg_dl ?? 'Tidak diperiksa' }}</strong></div>
                                <div>Skrining TBC: <strong>{{ $pl->status_skrining_tbc ?? '-' }}</strong></div>
                                <div>Risiko: <strong>{{ $pl->status_risiko ?? '-' }}</strong></div>
                            </div>
                        @endif
                        @if($k->pemeriksaanIndera)
                            @php $pi = $k->pemeriksaanIndera; @endphp
                            <div class="mt-2 pt-2 border-t border-slate-200 text-xs text-slate-600">
                                <strong>6 Bulanan Indera:</strong> Mata Ka/Ki: {{ $pi->penglihatan_mata_kanan }}/{{ $pi->penglihatan_mata_kiri }} · Telinga Ka/Ki: {{ $pi->pendengaran_telinga_kanan }}/{{ $pi->pendengaran_telinga_kiri }}
                            </div>
                        @endif
                        @if($k->skriningPuma)
                            @php $pm = $k->skriningPuma; @endphp
                            <div class="mt-2 pt-2 border-t border-slate-200 text-xs text-slate-600">
                                <strong>Tahunan PPOK PUMA:</strong> Skor <strong>{{ $pm->total_skor_puma }}</strong> ({{ ucfirst($pm->kategori_risiko_puma) }})
                            </div>
                        @endif
                        @if($k->imunisasi->count() || $k->vitamin->count() || $k->rujukan->count())
                            <div class="mt-2 pt-2 border-t border-slate-200 flex flex-wrap gap-1.5">
                                @foreach($k->imunisasi as $im)<span class="badge bg-sky-50 text-sky-700">Imunisasi: {{ $im->jenisImunisasi->kode_imunisasi }}</span>@endforeach
                                @foreach($k->vitamin as $vt)<span class="badge bg-emerald-50 text-emerald-700">{{ str_replace('_', ' ', ucfirst($vt->jenis_vitamin)) }}</span>@endforeach
                                @foreach($k->rujukan as $rj)<span class="badge bg-rose-50 text-rose-700">Rujukan: {{ ucfirst($rj->fasilitas_tujuan) }} ({{ $rj->status_tindak_lanjut }})</span>@endforeach
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-xs text-slate-400">Belum ada riwayat kunjungan pemeriksaan.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const dataBalita = @json($grafikBalita);
if (dataBalita.length && document.getElementById('chartPesertaBalita')) {
    new Chart(document.getElementById('chartPesertaBalita'), {
        type: 'line',
        data: {
            labels: dataBalita.map(d => d.tanggal),
            datasets: [{ label: 'Berat Badan (kg)', data: dataBalita.map(d => d.bb), borderColor: '#0F5C56', backgroundColor: 'rgba(15,92,86,0.12)', fill: true, tension: 0.3, pointRadius: 4 }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
}
const dataLansia = @json($grafikLansia);
if (dataLansia.length && document.getElementById('chartPesertaLansia')) {
    new Chart(document.getElementById('chartPesertaLansia'), {
        type: 'line',
        data: {
            labels: dataLansia.map(d => d.tanggal),
            datasets: [
                { label: 'Sistolik (mmHg)', data: dataLansia.map(d => d.sistolik), borderColor: '#B83232', tension: 0.3, pointRadius: 4 },
                { label: 'Diastolik (mmHg)', data: dataLansia.map(d => d.diastolik), borderColor: '#0F5C56', tension: 0.3, pointRadius: 4 },
            ]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
}
</script>
@endpush
