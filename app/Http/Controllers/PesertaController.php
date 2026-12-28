<?php

namespace App\Http\Controllers;

use App\Models\JenisPenyakit;
use App\Models\KategoriPeserta;
use App\Models\Peserta;
use App\Models\RiwayatKehamilan;
use App\Models\RiwayatPenyakitPeserta;
use App\Services\AuditLogger;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PesertaController extends Controller
{
    public function index(Request $request)
    {
        $query = Peserta::with('kategori');

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_lengkap', 'like', "%{$q}%")
                    ->orWhere('nomor_identitas_peserta', 'like', "%{$q}%")
                    ->orWhere('nik', 'like', "%{$q}%")
                    ->orWhere('nama_orang_tua_wali', 'like', "%{$q}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('id_kategori_saat_ini', $request->kategori);
        }

        if ($request->filled('status')) {
            $query->where('status_peserta', $request->status);
        }

        $peserta = $query->orderByDesc('id_peserta')->paginate(12)->withQueryString();
        $kategoriList = KategoriPeserta::orderBy('id_kategori')->get();
        $jumlahArsip = Peserta::onlyTrashed()->count();

        return view('peserta.index', compact('peserta', 'kategoriList', 'jumlahArsip'));
    }

    public function arsip(Request $request)
    {
        $query = Peserta::onlyTrashed()->with(['kategori'])->withCount('kunjungan');

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_lengkap', 'like', "%{$q}%")
                    ->orWhere('nomor_identitas_peserta', 'like', "%{$q}%")
                    ->orWhere('nik', 'like', "%{$q}%");
            });
        }

        $arsip = $query->orderByDesc('deleted_at')->paginate(12)->withQueryString();

        return view('peserta.arsip', compact('arsip'));
    }

    public function restore(int $id)
    {
        $peserta = Peserta::onlyTrashed()->findOrFail($id);
        $lama = ['status_peserta' => $peserta->status_peserta, 'deleted_at' => $peserta->deleted_at?->toDateTimeString()];

        $peserta->restore();
        $peserta->update([
            'status_peserta' => 'aktif',
            'updated_by' => Auth::id(),
        ]);

        AuditLogger::log('peserta', $peserta->id_peserta, 'UPDATE', $lama, [
            'status_peserta' => 'aktif',
            'deleted_at' => null,
            'aksi_khusus' => 'restore_arsip',
        ]);

        return redirect()->route('peserta.arsip')
            ->with('sukses', "Peserta {$peserta->nama_lengkap} berhasil dipulihkan dan aktif kembali.");
    }

    public function create()
    {
        $kategoriList = KategoriPeserta::orderBy('id_kategori')->get();
        $penyakitList = JenisPenyakit::orderBy('id_jenis_penyakit')->get();
        return view('peserta.form', [
            'peserta' => new Peserta(['status_peserta' => 'aktif']),
            'kategoriList' => $kategoriList,
            'penyakitList' => $penyakitList,
            'riwayatPribadiIds' => [],
            'riwayatKeluargaIds' => [],
            'mode' => 'create',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validatePeserta($request);
        $data['sync_id'] = (string) Str::uuid();
        $data['nomor_identitas_peserta'] = $this->generateNomorPeserta();
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();
        $data['status_sinkronisasi'] = 'synced';

        $peserta = Peserta::create($data);
        $this->syncRiwayatPenyakit($peserta, $request);

        AuditLogger::log('peserta', $peserta->id_peserta, 'INSERT', null, $peserta->toArray());

        return redirect()->route('peserta.show', $peserta->id_peserta)
            ->with('sukses', "Peserta {$peserta->nama_lengkap} berhasil ditambahkan (ID: {$peserta->nomor_identitas_peserta}).");
    }

    public function show(Peserta $peserta)
    {
        $peserta->load([
            'kategori',
            'riwayatPenyakit.jenisPenyakit',
            'riwayatKehamilan.pemeriksaan.kunjungan',
            'kunjungan.kategori',
            'kunjungan.kaderPencatat',
            'kunjungan.pemeriksaanBayiBalita',
            'kunjungan.pemeriksaanIbuHamil',
            'kunjungan.pemeriksaanLansia',
            'kunjungan.pemeriksaanIndera',
            'kunjungan.skriningPuma',
            'kunjungan.imunisasi.jenisImunisasi',
            'kunjungan.vitamin',
            'kunjungan.pmt',
            'kunjungan.penyuluhan',
            'kunjungan.rujukan',
        ]);

        // Data grafik perkembangan pribadi (kronologis naik)
        $grafikBalita = $peserta->kunjungan
            ->filter(fn ($k) => $k->pemeriksaanBayiBalita)
            ->sortBy('tanggal_kunjungan')
            ->map(fn ($k) => [
                'tanggal' => $k->tanggal_kunjungan->format('d/m/Y'),
                'bb' => (float) $k->pemeriksaanBayiBalita->berat_badan_kg,
                'tb' => (float) $k->pemeriksaanBayiBalita->panjang_tinggi_badan_cm,
            ])->values();

        $grafikLansia = $peserta->kunjungan
            ->filter(fn ($k) => $k->pemeriksaanLansia)
            ->sortBy('tanggal_kunjungan')
            ->map(fn ($k) => [
                'tanggal' => $k->tanggal_kunjungan->format('d/m/Y'),
                'sistolik' => $k->pemeriksaanLansia->tekanan_darah_sistolik,
                'diastolik' => $k->pemeriksaanLansia->tekanan_darah_diastolik,
                'gula' => $k->pemeriksaanLansia->kadar_gula_darah_mg_dl ? (float) $k->pemeriksaanLansia->kadar_gula_darah_mg_dl : null,
            ])->values();

        return view('peserta.show', compact('peserta', 'grafikBalita', 'grafikLansia'));
    }

    public function edit(Peserta $peserta)
    {
        $peserta->load('riwayatPenyakit');
        $kategoriList = KategoriPeserta::orderBy('id_kategori')->get();
        $penyakitList = JenisPenyakit::orderBy('id_jenis_penyakit')->get();
        $riwayatPribadiIds = $peserta->riwayatPenyakit->where('sumber_riwayat', 'pribadi')->pluck('id_jenis_penyakit')->all();
        $riwayatKeluargaIds = $peserta->riwayatPenyakit->where('sumber_riwayat', 'keluarga')->pluck('id_jenis_penyakit')->all();

        return view('peserta.form', [
            'peserta' => $peserta,
            'kategoriList' => $kategoriList,
            'penyakitList' => $penyakitList,
            'riwayatPribadiIds' => $riwayatPribadiIds,
            'riwayatKeluargaIds' => $riwayatKeluargaIds,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, Peserta $peserta)
    {
        $lama = $peserta->toArray();
        $data = $this->validatePeserta($request, $peserta->id_peserta);
        $data['updated_by'] = Auth::id();

        $peserta->update($data);
        $this->syncRiwayatPenyakit($peserta, $request);

        AuditLogger::log('peserta', $peserta->id_peserta, 'UPDATE', $lama, $peserta->fresh()->toArray());

        return redirect()->route('peserta.show', $peserta->id_peserta)
            ->with('sukses', 'Data peserta berhasil diperbarui.');
    }

    public function destroy(Peserta $peserta)
    {
        // Soft delete / nonaktifkan — riwayat pemeriksaan TIDAK pernah dihapus!
        $lama = ['status_peserta' => $peserta->status_peserta, 'deleted_at' => $peserta->deleted_at];
        $peserta->update([
            'status_peserta' => 'nonaktif',
            'updated_by' => Auth::id(),
        ]);
        $peserta->delete();

        AuditLogger::log('peserta', $peserta->id_peserta, 'SOFT_DELETE', $lama, ['status_peserta' => 'nonaktif']);

        return redirect()->route('peserta.index')
            ->with('sukses', "Peserta {$peserta->nama_lengkap} dinonaktifkan. Seluruh riwayat pemeriksaan tetap aman tersimpan.");
    }

    public function storeKehamilan(Request $request, Peserta $peserta)
    {
        $data = $request->validate([
            'hpht' => ['nullable', 'date'],
            'hpl' => ['nullable', 'date'],
            'gravida' => ['nullable', 'integer', 'min:1', 'max:20'],
            'partus' => ['nullable', 'integer', 'min:0', 'max:20'],
            'abortus' => ['nullable', 'integer', 'min:0', 'max:20'],
            'tinggi_badan_awal_cm' => ['nullable', 'numeric', 'min:100', 'max:220'],
            'catatan_riwayat' => ['nullable', 'string', 'max:1000'],
        ]);

        // Hitung HPL otomatis (rumus Naegele: HPHT + 280 hari) jika HPHT diisi & HPL kosong
        if (! empty($data['hpht']) && empty($data['hpl'])) {
            $data['hpl'] = Carbon::parse($data['hpht'])->addDays(280)->toDateString();
        }

        $nextUrutan = (int) RiwayatKehamilan::withTrashed()->where('id_peserta', $peserta->id_peserta)->max('kehamilan_ke') + 1;

        $kehamilan = RiwayatKehamilan::create(array_merge($data, [
            'sync_id' => (string) Str::uuid(),
            'id_peserta' => $peserta->id_peserta,
            'kehamilan_ke' => $nextUrutan,
            'status_kehamilan' => 'berjalan',
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]));

        AuditLogger::log('riwayat_kehamilan', $kehamilan->id_kehamilan, 'INSERT', null, $kehamilan->toArray());

        return back()->with('sukses', "Episode kehamilan ke-{$nextUrutan} berhasil ditambahkan.");
    }

    private function validatePeserta(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'id_kategori_saat_ini' => ['required', 'exists:kategori_peserta,id_kategori'],
            'nik' => [
                'nullable', 'digits:16',
                Rule::unique('peserta', 'nik')->ignore($ignoreId, 'id_peserta'),
            ],
            'nama_lengkap' => ['required', 'string', 'max:120'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tempat_lahir' => ['nullable', 'string', 'max:80'],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'dusun' => ['nullable', 'string', 'max:80'],
            'rt' => ['nullable', 'string', 'max:5'],
            'rw' => ['nullable', 'string', 'max:5'],
            'desa_kelurahan' => ['nullable', 'string', 'max:80'],
            'kecamatan' => ['nullable', 'string', 'max:80'],
            'nama_orang_tua_wali' => ['nullable', 'string', 'max:120'],
            'berat_badan_lahir_gram' => ['nullable', 'integer', 'min:500', 'max:7000'],
            'panjang_badan_lahir_cm' => ['nullable', 'numeric', 'min:25', 'max:70'],
            'status_perkawinan' => ['nullable', Rule::in(['menikah', 'tidak_menikah', 'cerai_hidup', 'cerai_mati'])],
            'pekerjaan' => ['nullable', 'string', 'max:80'],
            'status_peserta' => ['required', Rule::in(['aktif', 'pindah', 'meninggal', 'nonaktif'])],
        ], [
            'nik.digits' => 'NIK harus tepat 16 angka (atau kosongkan jika belum memiliki NIK).',
            'nik.unique' => 'NIK tersebut sudah terdaftar pada peserta lain.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
        ]);
    }

    private function syncRiwayatPenyakit(Peserta $peserta, Request $request): void
    {
        if (! $request->has('sync_penyakit_flag')) {
            return;
        }

        RiwayatPenyakitPeserta::where('id_peserta', $peserta->id_peserta)->delete();

        foreach (['pribadi' => 'penyakit_pribadi', 'keluarga' => 'penyakit_keluarga'] as $sumber => $inputName) {
            foreach ((array) $request->input($inputName, []) as $idPenyakit) {
                RiwayatPenyakitPeserta::create([
                    'id_peserta' => $peserta->id_peserta,
                    'id_jenis_penyakit' => (int) $idPenyakit,
                    'sumber_riwayat' => $sumber,
                    'tanggal_dicatat' => now()->toDateString(),
                    'created_by' => Auth::id(),
                ]);
            }
        }
    }

    private function generateNomorPeserta(): string
    {
        $tahun = now()->format('Y');
        $prefix = "PM4-{$tahun}-";
        $last = Peserta::withTrashed()
            ->where('nomor_identitas_peserta', 'like', "{$prefix}%")
            ->orderByDesc('id_peserta')
            ->value('nomor_identitas_peserta');

        $seq = $last ? ((int) substr($last, -4)) + 1 : 1;
        return $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
