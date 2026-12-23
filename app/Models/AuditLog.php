<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    public $timestamps = false;
    protected $table = 'audit_log';
    protected $primaryKey = 'id_log';

    protected $fillable = [
        'id_pengguna', 'nama_tabel', 'id_rekaman', 'aksi',
        'data_lama', 'data_baru', 'alamat_ip', 'user_agent', 'waktu_aksi',
    ];

    protected function casts(): array
    {
        return ['waktu_aksi' => 'datetime'];
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}
