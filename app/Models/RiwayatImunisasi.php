<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatImunisasi extends Model
{
    protected $table = 'riwayat_imunisasi';
    protected $primaryKey = 'id_riwayat_imunisasi';

    protected $fillable = [
        'sync_id', 'id_kunjungan', 'id_jenis_imunisasi', 'tanggal_imunisasi',
        'status_kelengkapan', 'nama_petugas', 'catatan', 'status_sinkronisasi', 'created_by',
    ];

    protected function casts(): array
    {
        return ['tanggal_imunisasi' => 'date'];
    }

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'id_kunjungan', 'id_kunjungan');
    }

    public function jenisImunisasi()
    {
        return $this->belongsTo(JenisImunisasi::class, 'id_jenis_imunisasi', 'id_jenis_imunisasi');
    }
}
