<?php

namespace App\Http\Controllers;

use App\Models\KategoriPeserta;
use App\Models\Kunjungan;
use App\Models\PemeriksaanBayiBalita;
use App\Models\PemeriksaanLansia;
use App\Models\Peserta;
use App\Models\SinkronisasiData;
use App\Services\AuditLogger;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SyncController extends Controller
{
    public function master()
    {
        return response()->json([
            'status' => 'ok',
            'server_time' => now()->toIso8601String(),
            'kategori' => KategoriPeserta::orderBy('id_kategori')->get(['id_kategori', 'kode_kategori', 'nama_kategori']),
            'peserta' => Peserta::where('status_peserta', 'aktif')
                ->orderBy('nama_lengkap')
                ->get(['id_peserta', 'sync_id', 'nomor_identitas_peserta', 'nama_lengkap', 'id_kategori_saat_ini', 'tanggal_lahir', 'jenis_kelamin']),
        ]);
    }

    public function push(Request $request)
    {
        $items = $request->input('items', []);
        if (! is_array($items)) {
            return response()->json(['status' => 'error', 'message' => 'Format payload tidak valid.'], 422);
        }

        $results = [];

        foreach ($items as $item) {
            $syncId = $item['sync_id'] ?? null;
            $tipe = $item['tipe'] ?? 'kunjungan';
            $payload = $item['payload'] ?? [];
            $perangkat = $item['perangkat_id'] ?? 'PWA-CLIENT';

            if (! $syncId || ! is_array($payload)) {
                $results[] = ['sync_id' => $syncId, 'status' => 'failed', 'message' => 'sync_id atau payload kosong.'];
                continue;
            }

            try {
                // Idempotency check: cegah duplikasi jika sync_id sudah pernah tersimpan di server
                $existing = Kunjungan::where('sync_id', $syncId)->first();
                if ($existing) {
                    $this->recordSyncLog($syncId, $perangkat, 'kunjungan', $item['local_id'] ?? null, $existing->id_kunjungan, $payload, 'synced', 'Sudah ada (duplikasi dicegah)');
                    $results[] = ['sync_id' => $syncId, 'status' => 'synced', 'server_id' => $existing->id_kunjungan, 'duplicate_prevented' => true];
                    continue;
                }

                if ($tipe === 'kunjungan') {
                    $peserta = Peserta::find($payload['id_peserta'] ?? null);
                    if (! $peserta) {
                        $this->recordSyncLog($syncId, $perangkat, 'kunjungan', $item['local_id'] ?? null, null, $payload, 'failed', 'Peserta tidak ditemukan di server');
                        $results[] = ['sync_id' => $syncId, 'status' => 'failed', 'message' => 'Peserta tidak ditemukan.'];
                        continue;
                    }

                    $kunjungan = DB::transaction(function () use ($syncId, $peserta, $payload) {
                        $tgl = Carbon::parse($payload['tanggal_kunjungan'] ?? now()->toDateString());
                        $k = Kunjungan::create([
                            'sync_id' => $syncId,
                            'id_peserta' => $peserta->id_peserta,
                            'id_kategori_saat_kunjungan' => $peserta->id_kategori_saat_ini,
                            'id_kader_pencatat' => Auth::user()->kader?->id_kader,
                            'tanggal_kunjungan' => $tgl->toDateString(),
                            'tempat_layanan' => $payload['tempat_layanan'] ?? 'kunjungan_rumah',
                            'umur_bulan_saat_kunjungan' => (int) $peserta->tanggal_lahir->diffInMonths($tgl),
                            'umur_tahun_saat_kunjungan' => (int) $peserta->tanggal_lahir->diffInYears($tgl),
                            'keluhan_umum' => $payload['keluhan_umum'] ?? null,
                            'catatan_kunjungan' => '[SYNC OFFLINE] ' . ($payload['catatan_kunjungan'] ?? ''),
                            'status_sinkronisasi' => 'synced',
                            'created_by' => Auth::id(),
                            'updated_by' => Auth::id(),
                        ]);

                        if (! empty($payload['berat_badan_kg']) && in_array($peserta->id_kategori_saat_ini, [1, 2], true)) {
                            PemeriksaanBayiBalita::create([
                                'sync_id' => (string) Str::uuid(),
                                'id_kunjungan' => $k->id_kunjungan,
                                'berat_badan_kg' => $payload['berat_badan_kg'],
                                'panjang_tinggi_badan_cm' => $payload['panjang_tinggi_badan_cm'] ?? null,
                                'status_sinkronisasi' => 'synced',
                                'created_by' => Auth::id(),
                                'updated_by' => Auth::id(),
                            ]);
                        }

                        if (! empty($payload['berat_badan_kg']) && $peserta->id_kategori_saat_ini === 4) {
                            $bb = (float) $payload['berat_badan_kg'];
                            $tb = ! empty($payload['tinggi_badan_cm']) ? (float) $payload['tinggi_badan_cm'] : null;
                            $imt = ($tb && $tb > 0) ? round($bb / pow($tb / 100, 2), 2) : null;
                            PemeriksaanLansia::create([
                                'sync_id' => (string) Str::uuid(),
                                'id_kunjungan' => $k->id_kunjungan,
                                'berat_badan_kg' => $bb,
                                'tinggi_badan_cm' => $tb,
                                'imt' => $imt,
                                'tekanan_darah_sistolik' => $payload['td_sistolik'] ?? null,
                                'tekanan_darah_diastolik' => $payload['td_diastolik'] ?? null,
                                'status_sinkronisasi' => 'synced',
                                'created_by' => Auth::id(),
                                'updated_by' => Auth::id(),
                            ]);
                        }

                        AuditLogger::log('kunjungan', $k->id_kunjungan, 'INSERT', null, ['sync_id' => $syncId, 'sumber' => 'offline_pwa']);
                        return $k;
                    });

                    $this->recordSyncLog($syncId, $perangkat, 'kunjungan', $item['local_id'] ?? null, $kunjungan->id_kunjungan, $payload, 'synced', null);
                    $results[] = ['sync_id' => $syncId, 'status' => 'synced', 'server_id' => $kunjungan->id_kunjungan];
                }
            } catch (\Throwable $e) {
                $this->recordSyncLog($syncId, $perangkat, $tipe, $item['local_id'] ?? null, null, $payload, 'failed', $e->getMessage());
                $results[] = ['sync_id' => $syncId, 'status' => 'failed', 'message' => $e->getMessage()];
            }
        }

        return response()->json(['status' => 'ok', 'results' => $results]);
    }

    public function status()
    {
        return response()->json([
            'status' => 'online',
            'server_time' => now()->toIso8601String(),
            'pending_logs' => SinkronisasiData::where('status_sinkronisasi', 'pending')->count(),
            'failed_logs' => SinkronisasiData::where('status_sinkronisasi', 'failed')->count(),
        ]);
    }

    private function recordSyncLog(
        string $syncId,
        string $perangkat,
        string $tabel,
        ?string $localId,
        ?int $serverId,
        array $payload,
        string $status,
        ?string $error
    ): void {
        SinkronisasiData::updateOrCreate(
            ['sync_id' => $syncId, 'nama_tabel' => $tabel, 'operasi' => 'INSERT'],
            [
                'id_pengguna' => Auth::id(),
                'perangkat_id' => $perangkat,
                'id_rekaman_lokal' => $localId,
                'id_rekaman_server' => $serverId,
                'payload_data' => json_encode($payload, JSON_UNESCAPED_UNICODE),
                'status_sinkronisasi' => $status,
                'pesan_error' => $error,
                'waktu_sinkron' => $status === 'synced' ? now() : null,
            ]
        );
    }
}
