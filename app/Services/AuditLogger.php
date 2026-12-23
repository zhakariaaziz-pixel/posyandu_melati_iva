<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AuditLogger
{
    public static function log(
        string $namaTabel,
        int $idRekaman,
        string $aksi,
        ?array $dataLama = null,
        ?array $dataBaru = null,
        ?int $idPengguna = null
    ): void {
        try {
            $request = request();
            AuditLog::create([
                'id_pengguna' => $idPengguna ?? Auth::id(),
                'nama_tabel'  => $namaTabel,
                'id_rekaman'  => $idRekaman,
                'aksi'        => $aksi,
                'data_lama'   => $dataLama ? json_encode($dataLama, JSON_UNESCAPED_UNICODE) : null,
                'data_baru'   => $dataBaru ? json_encode($dataBaru, JSON_UNESCAPED_UNICODE) : null,
                'alamat_ip'   => $request?->ip(),
                'user_agent'  => $request ? substr((string) $request->userAgent(), 0, 255) : null,
                'waktu_aksi'  => now(),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
