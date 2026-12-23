<?php

namespace App\Http\Controllers;

use App\Models\JadwalKegiatan;
use App\Models\KategoriPeserta;
use App\Models\Kunjungan;
use App\Models\PemberianPmt;
use App\Models\PemberianVitamin;
use App\Models\PemeriksaanBayiBalita;
use App\Models\Peserta;
use App\Models\RiwayatImunisasi;
use App\Models\Rujukan;
use App\Models\SinkronisasiData;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPeserta = Peserta::where('status_peserta', 'aktif')->count();

        $perKategori = KategoriPeserta::withCount([
            'peserta as total_aktif' => fn ($q) => $q->where('status_peserta', 'aktif'),
        ])->orderBy('id_kategori')->get();

        $kunjunganBulanIni = Kunjungan::whereYear('tanggal_kunjungan', now()->year)
            ->whereMonth('tanggal_kunjungan', now()->month)
            ->count();

        $rujukanAktif = Rujukan::whereIn('status_tindak_lanjut', ['dirujuk', 'sudah_datang'])->count();
        $syncPending = SinkronisasiData::whereIn('status_sinkronisasi', ['pending', 'failed', 'conflict'])->count();

        // Tren kunjungan 6 bulan terakhir
        $trenKunjungan = Kunjungan::select(
            DB::raw("DATE_FORMAT(tanggal_kunjungan, '%Y-%m') as periode"),
            DB::raw('COUNT(*) as total')
        )
            ->groupBy('periode')
            ->orderByDesc('periode')
            ->limit(6)
            ->get()
            ->reverse()
            ->values();

        // Rata-rata BB balita/bayi per periode (contoh perkembangan agregat)
        $trenBb = PemeriksaanBayiBalita::join('kunjungan', 'kunjungan.id_kunjungan', '=', 'pemeriksaan_bayi_balita.id_kunjungan')
            ->select(
                DB::raw("DATE_FORMAT(kunjungan.tanggal_kunjungan, '%Y-%m') as periode"),
                DB::raw('ROUND(AVG(pemeriksaan_bayi_balita.berat_badan_kg), 2) as rata_bb')
            )
            ->whereNotNull('pemeriksaan_bayi_balita.berat_badan_kg')
            ->groupBy('periode')
            ->orderByDesc('periode')
            ->limit(6)
            ->get()
            ->reverse()
            ->values();

        $jadwalTerbaru = JadwalKegiatan::orderByDesc('tanggal_kegiatan')->limit(4)->get();
        $kunjunganTerbaru = Kunjungan::with(['peserta', 'kategori', 'kaderPencatat'])
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id_kunjungan')
            ->limit(6)
            ->get();

        $ringkasanPelayanan = [
            'imunisasi' => RiwayatImunisasi::count(),
            'vitamin'   => PemberianVitamin::count(),
            'pmt'       => PemberianPmt::count(),
            'rujukan'   => Rujukan::count(),
        ];

        return view('dashboard.index', compact(
            'totalPeserta',
            'perKategori',
            'kunjunganBulanIni',
            'rujukanAktif',
            'syncPending',
            'trenKunjungan',
            'trenBb',
            'jadwalTerbaru',
            'kunjunganTerbaru',
            'ringkasanPelayanan'
        ));
    }
}
