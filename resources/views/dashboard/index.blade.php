@extends('layouts.app')
@section('title', 'Dashboard')
@section('header', 'Dashboard Posyandu Melati IVA')
@section('subheader', 'Ringkasan data peserta, kunjungan, pelayanan, dan perkembangan')

@section('content')
{{-- Aksi Cepat --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div class="text-sm text-slate-600">
        Selamat datang, <strong class="text-slate-900">{{ auth()->user()->nama_lengkap }}</strong>.
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('peserta.create') }}" class="btn-secondary">+ Tambah Peserta</a>
        <a href="{{ route('pemeriksaan.create') }}" class="btn-primary">+ Catat Pemeriksaan</a>
    </div>
</div>

{{-- Kartu KPI Utama --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="card p-5">
        <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Total Peserta Aktif</div>
        <div class="mt-2 text-3xl font-bold text-melati-800">{{ $totalPeserta }}</div>
        <div class="mt-1 text-xs text-slate-500">4 kategori layanan</div>
    </div>
    <div class="card p-5">
        <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Kunjungan Bulan Ini</div>
        <div class="mt-2 text-3xl font-bold text-slate-900">{{ $kunjunganBulanIni }}</div>
        <div class="mt-1 text-xs text-slate-500">{{ now()->translatedFormat('F Y') }}</div>
    </div>
    <div class="card p-5">
        <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Rujukan Aktif</div>
        <div class="mt-2 text-3xl font-bold text-amberwarm-600">{{ $rujukanAktif }}</div>
        <div class="mt-1 text-xs text-slate-500">Perlu tindak lanjut</div>
    </div>
    <div class="card p-5">
        <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Antrean / Gagal Sync</div>
        <div class="mt-2 text-3xl font-bold {{ $syncPending > 0 ? 'text-rose-600' : 'text-emerald-700' }}">{{ $syncPending }}</div>
        <div class="mt-1 text-xs text-slate-500">Log sinkronisasi server</div>
    </div>
</div>

{{-- Distribusi 4 Kategori --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    @foreach ($perKategori as $kat)
        <a href="{{ route('peserta.index', ['kategori' => $kat->id_kategori]) }}" class="card p-4 hover:border-melati-500 transition flex items-center justify-between">
            <div>
                <div class="text-xs font-medium text-slate-500">{{ $kat->nama_kategori }}</div>
                <div class="text-2xl font-bold text-slate-900 mt-0.5">{{ $kat->total_aktif }}</div>
            </div>
            <span class="badge bg-melati-50 text-melati-700">{{ $kat->kode_kategori }}</span>
        </a>
    @endforeach
</div>

{{-- Grafik Chart.js (Lokal / Offline) --}}
<div class="grid lg:grid-cols-2 gap-6 mb-6">
    <div class="card p-5">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Statistik Kunjungan Bulanan</h2>
                <p class="text-xs text-slate-500">Total kunjungan tercatat per bulan</p>
            </div>
        </div>
        <div class="h-60">
            <canvas id="chartKunjungan"></canvas>
        </div>
    </div>
    <div class="card p-5">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Tren Rata-Rata Berat Badan Bayi &amp; Balita</h2>
                <p class="text-xs text-slate-500">Pemantauan perkembangan agregat (kg)</p>
            </div>
        </div>
        <div class="h-60">
            <canvas id="chartBb"></canvas>
        </div>
    </div>
</div>

{{-- Ringkasan Pelayanan, Jadwal, dan Kunjungan Terbaru --}}
<div class="grid lg:grid-cols-3 gap-6">
    <div class="card p-5">
        <h2 class="text-sm font-bold text-slate-900 mb-3">Ringkasan Pelayanan</h2>
        <div class="space-y-3 text-sm">
            <div class="flex justify-between py-2 border-b border-slate-100"><span class="text-slate-600">Imunisasi Diberikan</span><strong class="text-slate-900">{{ $ringkasanPelayanan['imunisasi'] }}</strong></div>
            <div class="flex justify-between py-2 border-b border-slate-100"><span class="text-slate-600">Pemberian Vitamin A</span><strong class="text-slate-900">{{ $ringkasanPelayanan['vitamin'] }}</strong></div>
            <div class="flex justify-between py-2 border-b border-slate-100"><span class="text-slate-600">Pemberian PMT</span><strong class="text-slate-900">{{ $ringkasanPelayanan['pmt'] }}</strong></div>
            <div class="flex justify-between py-2"><span class="text-slate-600">Total Rujukan</span><strong class="text-slate-900">{{ $ringkasanPelayanan['rujukan'] }}</strong></div>
        </div>
        <h3 class="text-sm font-bold text-slate-900 mt-6 mb-3">Kegiatan Terbaru</h3>
        <div class="space-y-2.5">
            @forelse ($jadwalTerbaru as $j)
                <a href="{{ route('kegiatan.show', $j->id_jadwal) }}" class="block p-3 rounded-lg bg-slate-50 hover:bg-melati-50 transition">
                    <div class="text-xs font-semibold text-slate-800">{{ $j->nama_acara }}</div>
                    <div class="text-[11px] text-slate-500 mt-0.5">{{ $j->tanggal_kegiatan->format('d/m/Y') }} · <span class="capitalize">{{ $j->status_pelaksanaan }}</span></div>
                </a>
            @empty
                <div class="text-xs text-slate-400">Belum ada jadwal kegiatan.</div>
            @endforelse
        </div>
    </div>

    <div class="card p-5 lg:col-span-2">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm font-bold text-slate-900">Kunjungan Terakhir</h2>
            <a href="{{ route('pemeriksaan.index') }}" class="text-xs font-semibold text-melati-700 hover:underline">Lihat semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs text-slate-500 border-b border-slate-200">
                        <th class="py-2 pr-3">Tanggal</th>
                        <th class="py-2 pr-3">Peserta</th>
                        <th class="py-2 pr-3">Kategori</th>
                        <th class="py-2">Kader Pencatat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($kunjunganTerbaru as $k)
                        <tr class="hover:bg-slate-50">
                            <td class="py-2.5 pr-3 text-xs whitespace-nowrap">{{ $k->tanggal_kunjungan->format('d/m/Y') }}</td>
                            <td class="py-2.5 pr-3">
                                <a href="{{ route('peserta.show', $k->id_peserta) }}" class="font-medium text-melati-700 hover:underline">{{ $k->peserta->nama_lengkap }}</a>
                            </td>
                            <td class="py-2.5 pr-3"><span class="badge bg-melati-50 text-melati-700">{{ $k->kategori->nama_kategori }}</span></td>
                            <td class="py-2.5 text-xs text-slate-600">{{ $k->kaderPencatat?->nama_kader ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-6 text-center text-xs text-slate-400">Belum ada kunjungan tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const trenKunjungan = @json($trenKunjungan);
const trenBb = @json($trenBb);

new Chart(document.getElementById('chartKunjungan'), {
    type: 'bar',
    data: {
        labels: trenKunjungan.map(i => i.periode),
        datasets: [{
            label: 'Jumlah Kunjungan',
            data: trenKunjungan.map(i => i.total),
            backgroundColor: '#0F5C56',
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    }
});

new Chart(document.getElementById('chartBb'), {
    type: 'line',
    data: {
        labels: trenBb.map(i => i.periode),
        datasets: [{
            label: 'Rata-rata BB (kg)',
            data: trenBb.map(i => i.rata_bb),
            borderColor: '#C98A1B',
            backgroundColor: 'rgba(201, 138, 27, 0.14)',
            fill: true,
            tension: 0.35,
            pointRadius: 4,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: false } }
    }
});
</script>
@endpush
