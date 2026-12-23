<?php

namespace App\Http\Controllers;

use App\Models\JadwalKegiatan;
use App\Models\JenisImunisasi;
use App\Models\Kader;
use App\Models\Kunjungan;
use App\Models\PemberianPmt;
use App\Models\PemberianVitamin;
use App\Models\Penyuluhan;
use App\Models\RiwayatImunisasi;
use App\Models\Rujukan;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PelayananController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->input('tab', 'imunisasi');

        $imunisasi = RiwayatImunisasi::with(['kunjungan.peserta', 'jenisImunisasi'])->orderByDesc('tanggal_imunisasi')->paginate(12, ['*'], 'p_imu');
        $vitamin = PemberianVitamin::with(['kunjungan.peserta'])->orderByDesc('tanggal_pemberian')->paginate(12, ['*'], 'p_vit');
        $pmt = PemberianPmt::with(['kunjungan.peserta', 'jadwal'])->orderByDesc('tanggal_pemberian')->paginate(12, ['*'], 'p_pmt');
        $penyuluhan = Penyuluhan::with(['kunjungan.peserta', 'jadwal', 'kaderPemberi'])->orderByDesc('tanggal_penyuluhan')->paginate(12, ['*'], 'p_pen');
        $rujukan = Rujukan::with(['kunjungan.peserta'])->orderByDesc('tanggal_rujukan')->paginate(12, ['*'], 'p_ruj');

        $kunjunganList = Kunjungan::with(['peserta', 'kategori'])->orderByDesc('tanggal_kunjungan')->limit(40)->get();
        $jadwalList = JadwalKegiatan::orderByDesc('tanggal_kegiatan')->limit(15)->get();
        $jenisImunisasiList = JenisImunisasi::where('status_aktif', true)->orderBy('usia_anjuran_bulan')->get();
        $kaderList = Kader::where('status_aktif', true)->orderBy('nama_kader')->get();

        return view('pelayanan.index', compact(
            'tab', 'imunisasi', 'vitamin', 'pmt', 'penyuluhan', 'rujukan',
            'kunjunganList', 'jadwalList', 'jenisImunisasiList', 'kaderList'
        ));
    }

    public function storeImunisasi(Request $request)
    {
        $data = $request->validate([
            'id_kunjungan' => ['required', 'exists:kunjungan,id_kunjungan'],
            'id_jenis_imunisasi' => ['required', 'exists:jenis_imunisasi,id_jenis_imunisasi'],
            'tanggal_imunisasi' => ['required', 'date'],
            'status_kelengkapan' => ['required', 'in:diberikan,lengkap,belum_lengkap'],
            'nama_petugas' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $exists = RiwayatImunisasi::where('id_kunjungan', $data['id_kunjungan'])
            ->where('id_jenis_imunisasi', $data['id_jenis_imunisasi'])->exists();
        if ($exists) {
            return back()->withErrors(['imunisasi' => 'Jenis imunisasi tersebut sudah tercatat pada kunjungan ini.']);
        }

        $row = RiwayatImunisasi::create(array_merge($data, ['sync_id' => (string) Str::uuid(), 'created_by' => Auth::id()]));
        AuditLogger::log('riwayat_imunisasi', $row->id_riwayat_imunisasi, 'INSERT', null, $row->toArray());

        return redirect()->route('pelayanan.index', ['tab' => 'imunisasi'])->with('sukses', 'Riwayat imunisasi berhasil ditambahkan.');
    }

    public function storeVitamin(Request $request)
    {
        $data = $request->validate([
            'id_kunjungan' => ['required', 'exists:kunjungan,id_kunjungan'],
            'jenis_vitamin' => ['required', 'in:vitamin_a_biru,vitamin_a_merah,lainnya'],
            'dosis' => ['nullable', 'string', 'max:50'],
            'tanggal_pemberian' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $row = PemberianVitamin::create(array_merge($data, ['sync_id' => (string) Str::uuid(), 'created_by' => Auth::id()]));
        AuditLogger::log('pemberian_vitamin', $row->id_pemberian_vitamin, 'INSERT', null, $row->toArray());

        return redirect()->route('pelayanan.index', ['tab' => 'vitamin'])->with('sukses', 'Pemberian vitamin berhasil dicatat.');
    }

    public function storePmt(Request $request)
    {
        $data = $request->validate([
            'id_kunjungan' => ['nullable', 'exists:kunjungan,id_kunjungan'],
            'id_jadwal' => ['nullable', 'exists:jadwal_kegiatan,id_jadwal'],
            'jenis_pmt' => ['required', 'in:penyuluhan,pemulihan_pangan_lokal'],
            'nama_menu_pmt' => ['required', 'string', 'max:150'],
            'jumlah_porsi' => ['nullable', 'numeric', 'min:0.5', 'max:1000'],
            'patuh_konsumsi' => ['nullable', 'in:ya,tidak'],
            'tanggal_pemberian' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $row = PemberianPmt::create(array_merge($data, ['sync_id' => (string) Str::uuid(), 'created_by' => Auth::id()]));
        AuditLogger::log('pemberian_pmt', $row->id_pemberian_pmt, 'INSERT', null, $row->toArray());

        return redirect()->route('pelayanan.index', ['tab' => 'pmt'])->with('sukses', 'Pemberian PMT berhasil dicatat.');
    }

    public function storePenyuluhan(Request $request)
    {
        $data = $request->validate([
            'id_kunjungan' => ['nullable', 'exists:kunjungan,id_kunjungan'],
            'id_jadwal' => ['nullable', 'exists:jadwal_kegiatan,id_jadwal'],
            'id_kader_pemberi' => ['nullable', 'exists:kader,id_kader'],
            'topik_penyuluhan' => ['required', 'string', 'max:200'],
            'ringkasan_materi' => ['nullable', 'string', 'max:1000'],
            'tanggal_penyuluhan' => ['required', 'date'],
        ]);

        $row = Penyuluhan::create(array_merge($data, ['sync_id' => (string) Str::uuid(), 'created_by' => Auth::id()]));
        AuditLogger::log('penyuluhan', $row->id_penyuluhan, 'INSERT', null, $row->toArray());

        return redirect()->route('pelayanan.index', ['tab' => 'penyuluhan'])->with('sukses', 'Penyuluhan berhasil dicatat.');
    }

    public function storeRujukan(Request $request)
    {
        $data = $request->validate([
            'id_kunjungan' => ['required', 'exists:kunjungan,id_kunjungan'],
            'sumber_rujukan' => ['required', 'in:bayi_balita,ibu_hamil,lansia_bulanan,indera,ppok_puma,lainnya'],
            'fasilitas_tujuan' => ['required', 'in:pustu,puskesmas,rumah_sakit,lainnya'],
            'nama_fasilitas' => ['nullable', 'string', 'max:150'],
            'alasan_rujukan' => ['required', 'string', 'max:1000'],
            'tanggal_rujukan' => ['required', 'date'],
        ]);

        $row = Rujukan::create(array_merge($data, [
            'sync_id' => (string) Str::uuid(),
            'status_tindak_lanjut' => 'dirujuk',
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]));
        AuditLogger::log('rujukan', $row->id_rujukan, 'INSERT', null, $row->toArray());

        return redirect()->route('pelayanan.index', ['tab' => 'rujukan'])->with('sukses', 'Data rujukan berhasil dicatat.');
    }

    public function updateStatusRujukan(Request $request, Rujukan $rujukan)
    {
        $data = $request->validate([
            'status_tindak_lanjut' => ['required', 'in:dirujuk,sudah_datang,selesai,batal'],
            'catatan_tindak_lanjut' => ['nullable', 'string', 'max:1000'],
        ]);

        $lama = ['status_tindak_lanjut' => $rujukan->status_tindak_lanjut];
        $rujukan->update(array_merge($data, ['updated_by' => Auth::id()]));
        AuditLogger::log('rujukan', $rujukan->id_rujukan, 'UPDATE', $lama, $data);

        return back()->with('sukses', 'Status tindak lanjut rujukan berhasil diperbarui.');
    }
}
