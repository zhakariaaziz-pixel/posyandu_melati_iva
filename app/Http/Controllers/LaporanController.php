<?php

namespace App\Http\Controllers;

use App\Models\KategoriPeserta;
use App\Models\Kunjungan;
use App\Models\PemeriksaanBayiBalita;
use App\Models\PemeriksaanIbuHamil;
use App\Models\PemeriksaanLansia;
use App\Models\Peserta;
use App\Models\RiwayatImunisasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $jenis = $request->input('jenis', 'bulanan');
        $periode = $request->input('periode', now()->format('Y-m'));
        $kategori = $request->input('kategori');

        [$judul, $headers, $rows] = $this->buildReportData($jenis, $periode, $kategori);
        $kategoriList = KategoriPeserta::orderBy('id_kategori')->get();

        return view('laporan.index', compact('jenis', 'periode', 'kategori', 'judul', 'headers', 'rows', 'kategoriList'));
    }

    public function exportPdf(Request $request)
    {
        $jenis = $request->input('jenis', 'bulanan');
        $periode = $request->input('periode', now()->format('Y-m'));
        $kategori = $request->input('kategori');

        [$judul, $headers, $rows] = $this->buildReportData($jenis, $periode, $kategori);

        $pdf = Pdf::loadView('laporan.pdf', [
            'judul' => $judul,
            'periode' => $periode,
            'headers' => $headers,
            'rows' => $rows,
            'dicetakOleh' => auth()->user()->nama_lengkap,
            'waktuCetak' => now()->format('d/m/Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download("laporan-{$jenis}-{$periode}.pdf");
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        $jenis = $request->input('jenis', 'bulanan');
        $periode = $request->input('periode', now()->format('Y-m'));
        $kategori = $request->input('kategori');

        [$judul, $headers, $rows] = $this->buildReportData($jenis, $periode, $kategori);
        $filename = "laporan-{$jenis}-{$periode}.csv";

        return response()->streamDownload(function () use ($judul, $periode, $headers, $rows) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel membaca karakter bahasa Indonesia dengan benar
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [$this->sanitizeCsvCell($judul . " (Periode: {$periode})")], ';');
            fputcsv($out, [], ';');
            fputcsv($out, array_map([$this, 'sanitizeCsvCell'], $headers), ';');
            foreach ($rows as $row) {
                fputcsv($out, array_map([$this, 'sanitizeCsvCell'], $row), ';');
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Cegah CSV/Excel Formula Injection: netralkan teks yang diawali =, +, -, @, tab, atau CR.
     */
    private function sanitizeCsvCell(mixed $value): string
    {
        if ($value === null) {
            return '';
        }
        $str = (string) $value;
        if ($str !== '' && $str !== '-' && ! is_numeric($str) && preg_match('/^[=+\-@\t\r]/', $str) === 1) {
            return "'" . $str;
        }
        return $str;
    }

    private function buildReportData(string $jenis, string $periode, ?string $kategori): array
    {
        $parts = explode('-', $periode);
        $tahun = count($parts) === 2 ? (int) $parts[0] : now()->year;
        $bulan = count($parts) === 2 ? (int) $parts[1] : now()->month;

        switch ($jenis) {
            case 'peserta':
                $data = Peserta::with('kategori')
                    ->when($kategori, fn ($q) => $q->where('id_kategori_saat_ini', $kategori))
                    ->orderBy('id_kategori_saat_ini')->orderBy('nama_lengkap')->get();
                return [
                    'Laporan Data Peserta PELITA (Posyandu Melati IV A)',
                    ['ID Peserta', 'Nama Lengkap', 'NIK (Masked)', 'L/P', 'Tanggal Lahir', 'Kategori', 'RT/RW', 'Status'],
                    $data->map(fn ($p) => [
                        $p->nomor_identitas_peserta, $p->nama_lengkap, $p->nik_masked,
                        $p->jenis_kelamin, $p->tanggal_lahir->format('d/m/Y'),
                        $p->kategori->nama_kategori, ($p->rt ?: '-') . '/' . ($p->rw ?: '-'), ucfirst($p->status_peserta),
                    ])->all(),
                ];

            case 'bayi_balita':
                $data = PemeriksaanBayiBalita::with(['kunjungan.peserta', 'kunjungan.kategori'])
                    ->whereHas('kunjungan', fn ($q) => $q->whereYear('tanggal_kunjungan', $tahun)->whereMonth('tanggal_kunjungan', $bulan))
                    ->get();
                return [
                    'Laporan Pemeriksaan Bayi & Balita',
                    ['Tanggal', 'ID Peserta', 'Nama', 'Umur (bln)', 'BB (kg)', 'PB/TB (cm)', 'LK (cm)', 'LiLA (cm)', 'Pertumbuhan', 'Status Gizi', 'Perkembangan'],
                    $data->map(fn ($r) => [
                        $r->kunjungan->tanggal_kunjungan->format('d/m/Y'),
                        $r->kunjungan->peserta->nomor_identitas_peserta,
                        $r->kunjungan->peserta->nama_lengkap,
                        $r->kunjungan->umur_bulan_saat_kunjungan,
                        $r->berat_badan_kg, $r->panjang_tinggi_badan_cm, $r->lingkar_kepala_cm, $r->lila_cm,
                        $r->status_pertumbuhan_bb ?: '-', $r->status_bb_pb_tb ?: '-', $r->hasil_perkembangan ?: '-',
                    ])->all(),
                ];

            case 'ibu_hamil':
                $data = PemeriksaanIbuHamil::with(['kunjungan.peserta', 'riwayatKehamilan'])
                    ->whereHas('kunjungan', fn ($q) => $q->whereYear('tanggal_kunjungan', $tahun)->whereMonth('tanggal_kunjungan', $bulan))
                    ->get();
                return [
                    'Laporan Pemeriksaan Ibu Hamil',
                    ['Tanggal', 'ID Peserta', 'Nama Ibu', 'Hamil Ke', 'Usia (mgg)', 'BB (kg)', 'TD (mmHg)', 'LiLA (cm)', 'TTD', 'Status Risiko'],
                    $data->map(fn ($r) => [
                        $r->kunjungan->tanggal_kunjungan->format('d/m/Y'),
                        $r->kunjungan->peserta->nomor_identitas_peserta,
                        $r->kunjungan->peserta->nama_lengkap,
                        $r->riwayatKehamilan->kehamilan_ke,
                        $r->usia_kehamilan_minggu, $r->berat_badan_kg,
                        ($r->tekanan_darah_sistolik ?: '-') . '/' . ($r->tekanan_darah_diastolik ?: '-'),
                        $r->lila_cm, $r->konsumsi_ttd ?: '-', $r->status_risiko_kehamilan ?: '-',
                    ])->all(),
                ];

            case 'lansia':
                $data = PemeriksaanLansia::with(['kunjungan.peserta', 'kunjungan.pemeriksaanIndera', 'kunjungan.skriningPuma'])
                    ->whereHas('kunjungan', fn ($q) => $q->whereYear('tanggal_kunjungan', $tahun)->whereMonth('tanggal_kunjungan', $bulan))
                    ->get();
                return [
                    'Laporan Pemeriksaan Lansia (Bulanan, Indera & PUMA)',
                    ['Tanggal', 'ID Peserta', 'Nama Lansia', 'BB/TB', 'IMT', 'TD (mmHg)', 'Gula Darah', 'TBC', 'PUMA Skor', 'Risiko'],
                    $data->map(fn ($r) => [
                        $r->kunjungan->tanggal_kunjungan->format('d/m/Y'),
                        $r->kunjungan->peserta->nomor_identitas_peserta,
                        $r->kunjungan->peserta->nama_lengkap,
                        ($r->berat_badan_kg ?: '-') . '/' . ($r->tinggi_badan_cm ?: '-'),
                        $r->imt ?: '-',
                        ($r->tekanan_darah_sistolik ?: '-') . '/' . ($r->tekanan_darah_diastolik ?: '-'),
                        $r->kadar_gula_darah_mg_dl ?: 'Tidak diperiksa',
                        $r->status_skrining_tbc ?: '-',
                        $r->kunjungan->skriningPuma?->total_skor_puma ?? '-',
                        $r->status_risiko ?: '-',
                    ])->all(),
                ];

            case 'imunisasi':
                $data = RiwayatImunisasi::with(['kunjungan.peserta', 'jenisImunisasi'])
                    ->whereYear('tanggal_imunisasi', $tahun)->whereMonth('tanggal_imunisasi', $bulan)->get();
                return [
                    'Laporan Pelayanan Imunisasi',
                    ['Tanggal', 'ID Peserta', 'Nama Peserta', 'Kode Vaksin', 'Nama Imunisasi', 'Status', 'Petugas'],
                    $data->map(fn ($r) => [
                        $r->tanggal_imunisasi->format('d/m/Y'),
                        $r->kunjungan->peserta->nomor_identitas_peserta,
                        $r->kunjungan->peserta->nama_lengkap,
                        $r->jenisImunisasi->kode_imunisasi,
                        $r->jenisImunisasi->nama_imunisasi,
                        $r->status_kelengkapan,
                        $r->nama_petugas ?: '-',
                    ])->all(),
                ];

            default:
                $data = Kunjungan::with(['peserta', 'kategori', 'kaderPencatat', 'rujukan'])
                    ->whereYear('tanggal_kunjungan', $tahun)->whereMonth('tanggal_kunjungan', $bulan)
                    ->when($kategori, fn ($q) => $q->where('id_kategori_saat_kunjungan', $kategori))
                    ->orderBy('tanggal_kunjungan')->get();
                return [
                    'Laporan Kunjungan Bulanan PELITA (Posyandu Melati IV A)',
                    ['Tanggal', 'ID Peserta', 'Nama Peserta', 'Kategori', 'Tempat', 'Kader Pencatat', 'Jumlah Rujukan'],
                    $data->map(fn ($k) => [
                        $k->tanggal_kunjungan->format('d/m/Y'),
                        $k->peserta->nomor_identitas_peserta,
                        $k->peserta->nama_lengkap,
                        $k->kategori->nama_kategori,
                        str_replace('_', ' ', ucfirst($k->tempat_layanan)),
                        $k->kaderPencatat?->nama_kader ?? '-',
                        $k->rujukan->count(),
                    ])->all(),
                ];
        }
    }
}
