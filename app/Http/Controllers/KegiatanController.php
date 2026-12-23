<?php

namespace App\Http\Controllers;

use App\Models\DetailKegiatan;
use App\Models\JadwalKegiatan;
use App\Models\JenisKegiatan;
use App\Models\Kader;
use App\Models\KehadiranKader;
use App\Models\KehadiranPeserta;
use App\Models\Peserta;
use App\Services\AuditLogger;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class KegiatanController extends Controller
{
    public function index()
    {
        $jadwal = JadwalKegiatan::withCount(['kehadiranPeserta', 'kehadiranKader', 'kunjungan'])
            ->with('detailKegiatan.jenisKegiatan')
            ->orderByDesc('tanggal_kegiatan')
            ->paginate(10);
        $jenisKegiatanList = JenisKegiatan::where('status_aktif', true)->orderBy('id_jenis_kegiatan')->get();

        return view('kegiatan.index', compact('jadwal', 'jenisKegiatanList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_acara' => ['required', 'string', 'max:120'],
            'tanggal_kegiatan' => ['required', 'date'],
            'waktu_mulai' => ['nullable', 'date_format:H:i'],
            'waktu_selesai' => ['nullable', 'date_format:H:i'],
            'lokasi' => ['nullable', 'string', 'max:120'],
            'status_pelaksanaan' => ['required', 'in:terjadwal,berlangsung,selesai,dibatalkan'],
            'catatan_kegiatan' => ['nullable', 'string', 'max:1000'],
            'jenis_kegiatan_ids' => ['nullable', 'array'],
        ]);

        $tgl = Carbon::parse($data['tanggal_kegiatan']);
        $jadwal = JadwalKegiatan::create([
            'sync_id' => (string) Str::uuid(),
            'tahun' => $tgl->year,
            'bulan' => $tgl->month,
            'nama_acara' => $data['nama_acara'],
            'tanggal_kegiatan' => $data['tanggal_kegiatan'],
            'waktu_mulai' => $data['waktu_mulai'] ?? null,
            'waktu_selesai' => $data['waktu_selesai'] ?? null,
            'lokasi' => $data['lokasi'] ?? null,
            'status_pelaksanaan' => $data['status_pelaksanaan'],
            'catatan_kegiatan' => $data['catatan_kegiatan'] ?? null,
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        foreach ((array) ($data['jenis_kegiatan_ids'] ?? []) as $idJenis) {
            DetailKegiatan::create([
                'id_jadwal' => $jadwal->id_jadwal,
                'id_jenis_kegiatan' => (int) $idJenis,
                'status_terlaksana' => $data['status_pelaksanaan'] === 'selesai',
            ]);
        }

        AuditLogger::log('jadwal_kegiatan', $jadwal->id_jadwal, 'INSERT', null, $jadwal->toArray());

        return redirect()->route('kegiatan.show', $jadwal->id_jadwal)->with('sukses', 'Jadwal kegiatan berhasil dibuat.');
    }

    public function show(JadwalKegiatan $kegiatan)
    {
        $kegiatan->load([
            'detailKegiatan.jenisKegiatan',
            'kehadiranPeserta.peserta.kategori',
            'kehadiranKader.kader',
            'pmt',
            'penyuluhan',
            'kunjungan.peserta',
        ]);

        $pesertaList = Peserta::with('kategori')->where('status_peserta', 'aktif')->orderBy('nama_lengkap')->get();
        $kaderList = Kader::where('status_aktif', true)->orderBy('nama_kader')->get();
        $jenisKegiatanList = JenisKegiatan::where('status_aktif', true)->orderBy('id_jenis_kegiatan')->get();

        return view('kegiatan.show', compact('kegiatan', 'pesertaList', 'kaderList', 'jenisKegiatanList'));
    }

    public function update(Request $request, JadwalKegiatan $kegiatan)
    {
        $data = $request->validate([
            'status_pelaksanaan' => ['required', 'in:terjadwal,berlangsung,selesai,dibatalkan'],
            'catatan_kegiatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $lama = ['status_pelaksanaan' => $kegiatan->status_pelaksanaan];
        $kegiatan->update(array_merge($data, ['updated_by' => Auth::id()]));
        AuditLogger::log('jadwal_kegiatan', $kegiatan->id_jadwal, 'UPDATE', $lama, $data);

        return back()->with('sukses', 'Status dan catatan kegiatan berhasil diperbarui.');
    }

    public function storeKehadiranPeserta(Request $request, JadwalKegiatan $kegiatan)
    {
        $data = $request->validate([
            'id_peserta' => ['required', 'exists:peserta,id_peserta'],
            'status_hadir' => ['required', 'in:hadir,izin,sakit,tidak_hadir'],
            'tanda_tangan' => ['nullable', 'boolean'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $row = KehadiranPeserta::updateOrCreate(
            ['id_jadwal' => $kegiatan->id_jadwal, 'id_peserta' => $data['id_peserta']],
            [
                'sync_id' => (string) Str::uuid(),
                'status_hadir' => $data['status_hadir'],
                'waktu_hadir' => $data['status_hadir'] === 'hadir' ? now() : null,
                'tanda_tangan' => $request->boolean('tanda_tangan'),
                'keterangan' => $data['keterangan'] ?? null,
                'created_by' => Auth::id(),
            ]
        );

        AuditLogger::log('kehadiran_peserta', $row->id_kehadiran_peserta, 'INSERT', null, $row->toArray());

        return back()->with('sukses', 'Kehadiran peserta berhasil disimpan.');
    }

    public function storeKehadiranKader(Request $request, JadwalKegiatan $kegiatan)
    {
        $data = $request->validate([
            'id_kader' => ['required', 'exists:kader,id_kader'],
            'status_hadir' => ['required', 'in:hadir,izin,sakit,tidak_hadir'],
            'tugas_meja' => ['nullable', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $row = KehadiranKader::updateOrCreate(
            ['id_jadwal' => $kegiatan->id_jadwal, 'id_kader' => $data['id_kader']],
            [
                'sync_id' => (string) Str::uuid(),
                'status_hadir' => $data['status_hadir'],
                'tugas_meja' => $data['tugas_meja'] ?? null,
                'keterangan' => $data['keterangan'] ?? null,
                'created_by' => Auth::id(),
            ]
        );

        AuditLogger::log('kehadiran_kader', $row->id_kehadiran_kader, 'INSERT', null, $row->toArray());

        return back()->with('sukses', 'Kehadiran kader berhasil disimpan.');
    }
}
