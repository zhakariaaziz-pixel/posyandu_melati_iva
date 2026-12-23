<?php

namespace App\Http\Controllers;

use App\Models\JadwalKegiatan;
use App\Models\JenisImunisasi;
use App\Models\Kader;
use App\Models\KategoriPeserta;
use App\Models\Kunjungan;
use App\Models\PemberianPmt;
use App\Models\PemberianVitamin;
use App\Models\PemeriksaanBayiBalita;
use App\Models\PemeriksaanIbuHamil;
use App\Models\PemeriksaanIndera;
use App\Models\PemeriksaanLansia;
use App\Models\Penyuluhan;
use App\Models\Peserta;
use App\Models\RiwayatImunisasi;
use App\Models\RiwayatKehamilan;
use App\Models\Rujukan;
use App\Models\SkriningPpokPuma;
use App\Services\AuditLogger;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PemeriksaanController extends Controller
{
    public function index(Request $request)
    {
        $query = Kunjungan::with([
            'peserta', 'kategori', 'kaderPencatat', 'jadwal',
            'pemeriksaanBayiBalita', 'pemeriksaanIbuHamil',
            'pemeriksaanLansia', 'pemeriksaanIndera', 'skriningPuma', 'rujukan',
        ]);

        if ($request->filled('kategori')) {
            $query->where('id_kategori_saat_kunjungan', $request->kategori);
        }
        if ($request->filled('bulan')) {
            $parts = explode('-', $request->bulan);
            if (count($parts) === 2) {
                $query->whereYear('tanggal_kunjungan', $parts[0])->whereMonth('tanggal_kunjungan', $parts[1]);
            }
        }
        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->whereHas('peserta', fn ($sub) => $sub->where('nama_lengkap', 'like', "%{$q}%")->orWhere('nomor_identitas_peserta', 'like', "%{$q}%"));
        }

        $kunjungan = $query->orderByDesc('tanggal_kunjungan')->orderByDesc('id_kunjungan')->paginate(15)->withQueryString();
        $kategoriList = KategoriPeserta::orderBy('id_kategori')->get();

        return view('pemeriksaan.index', compact('kunjungan', 'kategoriList'));
    }

    public function create(Request $request)
    {
        $pesertaList = Peserta::with(['kategori', 'riwayatKehamilan' => fn ($q) => $q->where('status_kehamilan', 'berjalan')])
            ->where('status_peserta', 'aktif')
            ->orderBy('nama_lengkap')
            ->get();
        $jadwalList = JadwalKegiatan::orderByDesc('tanggal_kegiatan')->limit(12)->get();
        $kaderList = Kader::where('status_aktif', true)->orderBy('nama_kader')->get();
        $imunisasiList = JenisImunisasi::where('status_aktif', true)->orderBy('usia_anjuran_bulan')->get();

        $selectedPeserta = $request->filled('peserta')
            ? Peserta::with(['kategori', 'riwayatKehamilan' => fn ($q) => $q->where('status_kehamilan', 'berjalan')])->find($request->peserta)
            : null;

        return view('pemeriksaan.create', compact('pesertaList', 'jadwalList', 'kaderList', 'imunisasiList', 'selectedPeserta'));
    }

    public function store(Request $request)
    {
        $base = $request->validate([
            'id_peserta' => ['required', 'exists:peserta,id_peserta'],
            'id_jadwal' => ['nullable', 'exists:jadwal_kegiatan,id_jadwal'],
            'id_kader_pencatat' => ['nullable', 'exists:kader,id_kader'],
            'tanggal_kunjungan' => ['required', 'date', 'before_or_equal:today'],
            'tempat_layanan' => ['required', 'in:posyandu,kunjungan_rumah,lainnya'],
            'keluhan_umum' => ['nullable', 'string', 'max:1000'],
            'catatan_kunjungan' => ['nullable', 'string', 'max:1000'],
        ]);

        $peserta = Peserta::with('kategori')->findOrFail($base['id_peserta']);
        $tgl = Carbon::parse($base['tanggal_kunjungan']);
        $umurBulan = (int) $peserta->tanggal_lahir->diffInMonths($tgl);
        $umurTahun = (int) $peserta->tanggal_lahir->diffInYears($tgl);

        $kunjungan = DB::transaction(function () use ($request, $base, $peserta, $umurBulan, $umurTahun) {
            $kunjungan = Kunjungan::create([
                'sync_id' => $request->input('sync_id') ?: (string) Str::uuid(),
                'id_peserta' => $peserta->id_peserta,
                'id_kategori_saat_kunjungan' => $peserta->id_kategori_saat_ini,
                'id_jadwal' => ! empty($base['id_jadwal']) ? $base['id_jadwal'] : null,
                'id_kader_pencatat' => ! empty($base['id_kader_pencatat']) ? $base['id_kader_pencatat'] : Auth::user()->kader?->id_kader,
                'tanggal_kunjungan' => $base['tanggal_kunjungan'],
                'tempat_layanan' => $base['tempat_layanan'],
                'umur_bulan_saat_kunjungan' => $umurBulan,
                'umur_tahun_saat_kunjungan' => $umurTahun,
                'keluhan_umum' => $base['keluhan_umum'] ?? null,
                'catatan_kunjungan' => $base['catatan_kunjungan'] ?? null,
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            $kode = $peserta->kategori->kode_kategori;

            if (in_array($kode, ['BAYI', 'BALITA'], true)) {
                $this->simpanBayiBalita($request, $kunjungan);
            } elseif ($kode === 'BUMIL') {
                $this->simpanIbuHamil($request, $kunjungan, $peserta);
            } elseif ($kode === 'LANSIA') {
                $this->simpanLansia($request, $kunjungan, $peserta, $umurTahun);
            }

            // Layanan opsional yang menyertai kunjungan
            foreach ((array) $request->input('imunisasi_ids', []) as $idImunisasi) {
                RiwayatImunisasi::create([
                    'sync_id' => (string) Str::uuid(),
                    'id_kunjungan' => $kunjungan->id_kunjungan,
                    'id_jenis_imunisasi' => (int) $idImunisasi,
                    'tanggal_imunisasi' => $kunjungan->tanggal_kunjungan,
                    'status_kelengkapan' => 'diberikan',
                    'nama_petugas' => $request->input('petugas_imunisasi'),
                    'created_by' => Auth::id(),
                ]);
            }

            if ($request->filled('jenis_vitamin')) {
                PemberianVitamin::create([
                    'sync_id' => (string) Str::uuid(),
                    'id_kunjungan' => $kunjungan->id_kunjungan,
                    'jenis_vitamin' => $request->input('jenis_vitamin'),
                    'dosis' => $request->input('dosis_vitamin'),
                    'tanggal_pemberian' => $kunjungan->tanggal_kunjungan,
                    'created_by' => Auth::id(),
                ]);
            }

            if ($request->filled('nama_menu_pmt')) {
                PemberianPmt::create([
                    'sync_id' => (string) Str::uuid(),
                    'id_kunjungan' => $kunjungan->id_kunjungan,
                    'id_jadwal' => $kunjungan->id_jadwal,
                    'jenis_pmt' => $request->input('jenis_pmt', 'penyuluhan'),
                    'nama_menu_pmt' => $request->input('nama_menu_pmt'),
                    'jumlah_porsi' => $request->input('jumlah_porsi') ?: 1,
                    'patuh_konsumsi' => $request->input('patuh_konsumsi') ?: null,
                    'tanggal_pemberian' => $kunjungan->tanggal_kunjungan,
                    'created_by' => Auth::id(),
                ]);
            }

            if ($request->filled('topik_penyuluhan')) {
                Penyuluhan::create([
                    'sync_id' => (string) Str::uuid(),
                    'id_kunjungan' => $kunjungan->id_kunjungan,
                    'id_jadwal' => $kunjungan->id_jadwal,
                    'id_kader_pemberi' => $kunjungan->id_kader_pencatat,
                    'topik_penyuluhan' => $request->input('topik_penyuluhan'),
                    'ringkasan_materi' => $request->input('ringkasan_materi'),
                    'tanggal_penyuluhan' => $kunjungan->tanggal_kunjungan,
                    'created_by' => Auth::id(),
                ]);
            }

            if ($request->filled('alasan_rujukan')) {
                $sumberMap = [
                    'BAYI' => 'bayi_balita',
                    'BALITA' => 'bayi_balita',
                    'BUMIL' => 'ibu_hamil',
                    'LANSIA' => 'lansia_bulanan',
                ];
                Rujukan::create([
                    'sync_id' => (string) Str::uuid(),
                    'id_kunjungan' => $kunjungan->id_kunjungan,
                    'sumber_rujukan' => $request->input('sumber_rujukan') ?: ($sumberMap[$kode] ?? 'lainnya'),
                    'fasilitas_tujuan' => $request->input('fasilitas_tujuan', 'puskesmas'),
                    'nama_fasilitas' => $request->input('nama_fasilitas'),
                    'alasan_rujukan' => $request->input('alasan_rujukan'),
                    'tanggal_rujukan' => $kunjungan->tanggal_kunjungan,
                    'status_tindak_lanjut' => 'dirujuk',
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);
            }

            AuditLogger::log('kunjungan', $kunjungan->id_kunjungan, 'INSERT', null, [
                'id_peserta' => $kunjungan->id_peserta,
                'tanggal_kunjungan' => $kunjungan->tanggal_kunjungan->toDateString(),
                'kategori' => $kode,
            ]);

            return $kunjungan;
        });

        return redirect()->route('peserta.show', $kunjungan->id_peserta)
            ->with('sukses', 'Kunjungan dan pemeriksaan berhasil disimpan ke riwayat tanpa menimpa data sebelumnya.');
    }

    private function simpanBayiBalita(Request $request, Kunjungan $kunjungan): void
    {
        $tbcBatuk = $request->boolean('bb_tbc_batuk');
        $tbcDemam = $request->boolean('bb_tbc_demam');
        $tbcBb = $request->boolean('bb_tbc_bb');
        $tbcKontak = $request->boolean('bb_tbc_kontak');
        $jumlahTbc = (int) $tbcBatuk + (int) $tbcDemam + (int) $tbcBb + (int) $tbcKontak;

        PemeriksaanBayiBalita::create([
            'sync_id' => (string) Str::uuid(),
            'id_kunjungan' => $kunjungan->id_kunjungan,
            'berat_badan_kg' => $request->input('bb_berat_badan_kg') ?: null,
            'panjang_tinggi_badan_cm' => $request->input('bb_panjang_tinggi_cm') ?: null,
            'cara_ukur_tb' => $request->input('bb_cara_ukur_tb') ?: null,
            'lingkar_kepala_cm' => $request->input('bb_lingkar_kepala_cm') ?: null,
            'lila_cm' => $request->input('bb_lila_cm') ?: null,
            'status_pertumbuhan_bb' => $request->input('bb_status_pertumbuhan') ?: null,
            'status_bb_u' => $request->input('bb_status_bb_u') ?: null,
            'status_pb_tb_u' => $request->input('bb_status_pb_tb_u') ?: null,
            'status_bb_pb_tb' => $request->input('bb_status_bb_pb_tb') ?: null,
            'status_lingkar_kepala' => $request->input('bb_status_lk') ?: null,
            'status_lila' => $request->input('bb_status_lila') ?: null,
            'hasil_perkembangan' => $request->input('bb_hasil_perkembangan') ?: null,
            'catatan_pemantauan_pertumbuhan' => $request->input('bb_catatan_pertumbuhan'),
            'asi_eksklusif' => $request->input('bb_asi_eksklusif') ?: null,
            'mp_asi_sesuai' => $request->input('bb_mp_asi_sesuai') ?: null,
            'keterangan_mp_asi' => $request->input('bb_keterangan_mp_asi'),
            'tbc_batuk_terus_menerus' => $tbcBatuk,
            'tbc_demam_2_minggu' => $tbcDemam,
            'tbc_bb_tidak_naik_turun' => $tbcBb,
            'tbc_kontak_erat' => $tbcKontak,
            'indikasi_rujuk_tbc' => $jumlahTbc >= 2, // Aturan kartu bayi/balita: >= 2 gejala
            'pemberian_obat_cacing' => $request->boolean('bb_obat_cacing'),
            'patuh_mt_pangan_lokal' => $request->input('bb_patuh_mt') ?: null,
            'gejala_sakit' => $request->boolean('bb_gejala_sakit'),
            'keterangan_gejala_sakit' => $request->input('bb_keterangan_sakit'),
            'keluhan' => $request->input('keluhan_umum'),
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);
    }

    private function simpanIbuHamil(Request $request, Kunjungan $kunjungan, Peserta $peserta): void
    {
        $idKehamilan = $request->input('id_kehamilan');

        if (! $idKehamilan) {
            $hpht = $request->input('bumil_hpht');
            $hpl = $request->input('bumil_hpl') ?: ($hpht ? Carbon::parse($hpht)->addDays(280)->toDateString() : null);
            $nextKe = (int) RiwayatKehamilan::withTrashed()->where('id_peserta', $peserta->id_peserta)->max('kehamilan_ke') + 1;
            $kehamilan = RiwayatKehamilan::create([
                'sync_id' => (string) Str::uuid(),
                'id_peserta' => $peserta->id_peserta,
                'kehamilan_ke' => $nextKe,
                'hpht' => $hpht ?: null,
                'hpl' => $hpl,
                'tinggi_badan_awal_cm' => $request->input('bumil_tb_cm') ?: null,
                'status_kehamilan' => 'berjalan',
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);
            $idKehamilan = $kehamilan->id_kehamilan;
        }

        PemeriksaanIbuHamil::create([
            'sync_id' => (string) Str::uuid(),
            'id_kunjungan' => $kunjungan->id_kunjungan,
            'id_kehamilan' => $idKehamilan,
            'usia_kehamilan_minggu' => $request->input('bumil_usia_minggu') ?: null,
            'berat_badan_kg' => $request->input('bumil_bb_kg') ?: null,
            'tinggi_badan_cm' => $request->input('bumil_tb_cm') ?: null,
            'tekanan_darah_sistolik' => $request->input('bumil_td_sistolik') ?: null,
            'tekanan_darah_diastolik' => $request->input('bumil_td_diastolik') ?: null,
            'lila_cm' => $request->input('bumil_lila_cm') ?: null,
            'hasil_pemeriksaan_kehamilan' => $request->input('bumil_hasil'),
            'keluhan_kehamilan' => $request->input('bumil_keluhan') ?: $request->input('keluhan_umum'),
            'konsumsi_ttd' => $request->input('bumil_konsumsi_ttd') ?: null,
            'jumlah_ttd_diberikan' => $request->input('bumil_jumlah_ttd') ?: null,
            'status_risiko_kehamilan' => $request->input('bumil_status_risiko') ?: null,
            'keterangan_risiko' => $request->input('bumil_keterangan_risiko'),
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);
    }

    private function simpanLansia(Request $request, Kunjungan $kunjungan, Peserta $peserta, int $umurTahun): void
    {
        // A. Rutin Bulanan (opsional — hanya simpan jika diaktifkan)
        if ($request->boolean('isi_lansia_bulanan', true)) {
            $bb = $request->input('ln_bb_kg') ? (float) $request->input('ln_bb_kg') : null;
            $tb = $request->input('ln_tb_cm') ? (float) $request->input('ln_tb_cm') : null;
            $imt = ($bb && $tb && $tb > 0) ? round($bb / pow($tb / 100, 2), 2) : null;
            $statusImt = $imt === null ? null : ($imt < 18.5 ? 'risiko_kurus' : ($imt > 24.9 ? 'risiko_lebih' : 'normal'));

            $tds = $request->input('ln_td_sistolik') ? (int) $request->input('ln_td_sistolik') : null;
            $tdd = $request->input('ln_td_diastolik') ? (int) $request->input('ln_td_diastolik') : null;
            $statusTd = ($tds !== null && $tdd !== null) ? (($tds >= 130 || $tdd >= 85) ? 'risiko' : 'normal') : null;

            $tbcBatuk = $request->boolean('ln_tbc_batuk');
            $tbcDemam = $request->boolean('ln_tbc_demam');
            $tbcBb = $request->boolean('ln_tbc_bb');
            $tbcKontak = $request->boolean('ln_tbc_kontak');
            $adaTbc = $tbcBatuk || $tbcDemam || $tbcBb || $tbcKontak;

            PemeriksaanLansia::create([
                'sync_id' => (string) Str::uuid(),
                'id_kunjungan' => $kunjungan->id_kunjungan,
                'berat_badan_kg' => $bb,
                'tinggi_badan_cm' => $tb,
                'imt' => $imt,
                'status_imt' => $statusImt,
                'lingkar_perut_cm' => $request->input('ln_lingkar_perut_cm') ?: null,
                'lila_cm' => $request->input('ln_lila_cm') ?: null,
                'tekanan_darah_sistolik' => $tds,
                'tekanan_darah_diastolik' => $tdd,
                'status_tekanan_darah' => $statusTd,
                'kadar_gula_darah_mg_dl' => $request->input('ln_gula_darah') ?: null,
                'status_gula_darah' => $request->input('ln_gula_darah') ? $request->input('ln_status_gula', 'normal') : 'tidak_diperiksa',
                'tbc_batuk_terus_menerus' => $tbcBatuk,
                'tbc_demam_2_minggu' => $tbcDemam,
                'tbc_bb_tetap_turun' => $tbcBb,
                'tbc_kontak_erat' => $tbcKontak,
                'status_skrining_tbc' => $adaTbc ? 'risiko' : 'normal', // Aturan kartu lansia: >= 1 gejala
                'risiko_merokok' => $request->boolean('ln_risiko_merokok'),
                'risiko_tinggi_gula' => $request->boolean('ln_risiko_gula'),
                'risiko_tinggi_garam' => $request->boolean('ln_risiko_garam'),
                'risiko_tinggi_lemak' => $request->boolean('ln_risiko_lemak'),
                'status_risiko' => $request->input('ln_status_risiko') ?: ($adaTbc || $statusTd === 'risiko' ? 'sedang' : 'rendah'),
                'catatan_risiko' => $request->input('ln_catatan_risiko'),
                'keluhan' => $request->input('keluhan_umum'),
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);
        }

        // B. 6 Bulanan: Indera (opsional)
        if ($request->boolean('isi_indera')) {
            PemeriksaanIndera::create([
                'sync_id' => (string) Str::uuid(),
                'id_kunjungan' => $kunjungan->id_kunjungan,
                'penglihatan_mata_kanan' => $request->input('ind_mata_kanan') ?: 'tidak_diperiksa',
                'penglihatan_mata_kiri' => $request->input('ind_mata_kiri') ?: 'tidak_diperiksa',
                'pendengaran_telinga_kanan' => $request->input('ind_telinga_kanan') ?: 'tidak_diperiksa',
                'pendengaran_telinga_kiri' => $request->input('ind_telinga_kiri') ?: 'tidak_diperiksa',
                'catatan_indera' => $request->input('ind_catatan'),
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);
        }

        // C. Tahunan: Skrining PPOK PUMA (opsional, kriteria usia >= 40 thn)
        if ($request->boolean('isi_puma') && $umurTahun >= 40) {
            $skorJk = $peserta->jenis_kelamin === 'L' ? 1 : 0;
            $skorUsia = $umurTahun >= 60 ? 2 : ($umurTahun >= 50 ? 1 : 0);
            $riwayatRokok = $request->input('puma_merokok', 'tidak');
            $skorRokok = match ($riwayatRokok) {
                '20_30_bks_th' => 1,
                'lebih_30_bks_th' => 2,
                default => 0,
            };
            $q1 = $request->boolean('puma_napas_pendek');
            $q2 = $request->boolean('puma_dahak');
            $q3 = $request->boolean('puma_batuk');
            $q4 = $request->boolean('puma_spirometri');
            $total = $skorJk + $skorUsia + $skorRokok + (int) $q1 + (int) $q2 + (int) $q3 + (int) $q4;

            SkriningPpokPuma::create([
                'sync_id' => (string) Str::uuid(),
                'id_kunjungan' => $kunjungan->id_kunjungan,
                'jenis_kelamin_saat_skrining' => $peserta->jenis_kelamin,
                'skor_jenis_kelamin' => $skorJk,
                'usia_saat_skrining' => $umurTahun,
                'skor_usia' => $skorUsia,
                'riwayat_merokok' => $riwayatRokok,
                'jumlah_rokok_per_hari' => $request->input('puma_rokok_hari') ?: null,
                'skor_merokok' => $skorRokok,
                'napas_pendek_jalan_cepat' => $q1,
                'dahak_tanpa_flu' => $q2,
                'batuk_tanpa_flu' => $q3,
                'pernah_spirometri_peakflow' => $q4,
                'riwayat_penyakit_terkait' => $request->input('puma_riwayat_penyakit'),
                'total_skor_puma' => $total,
                'kategori_risiko_puma' => $total >= 6 ? 'tinggi' : 'rendah',
                'catatan' => $request->input('puma_catatan'),
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);
        }
    }
}
