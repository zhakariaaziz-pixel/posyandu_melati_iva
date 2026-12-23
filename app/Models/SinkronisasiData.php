<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SinkronisasiData extends Model
{
    protected $table = 'sinkronisasi_data';
    protected $primaryKey = 'id_sinkronisasi';

    protected $fillable = [
        'sync_id', 'id_pengguna', 'perangkat_id', 'nama_tabel',
        'id_rekaman_lokal', 'id_rekaman_server', 'operasi',
        'payload_data', 'status_sinkronisasi', 'pesan_error',
        'waktu_dibuat_client', 'waktu_sinkron',
    ];

    protected function casts(): array
    {
        return [
            'waktu_dibuat_client' => 'datetime',
            'waktu_sinkron' => 'datetime',
        ];
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}
