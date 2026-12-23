<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JadwalKegiatan extends Model
{
    use SoftDeletes;

    protected $table = 'jadwal_kegiatan';
    protected $primaryKey = 'id_jadwal';

    protected $fillable = [
        'sync_id', 'tahun', 'bulan', 'nama_acara', 'tanggal_kegiatan',
        'waktu_mulai', 'waktu_selesai', 'lokasi', 'status_pelaksanaan',
        'catatan_kegiatan', 'status_sinkronisasi', 'created_by', 'updated_by',
    ];

    protected function casts(): array
    {
        return ['tanggal_kegiatan' => 'date'];
    }

    public function detailKegiatan()
    {
        return $this->hasMany(DetailKegiatan::class, 'id_jadwal', 'id_jadwal');
    }

    public function kehadiranPeserta()
    {
        return $this->hasMany(KehadiranPeserta::class, 'id_jadwal', 'id_jadwal');
    }

    public function kehadiranKader()
    {
        return $this->hasMany(KehadiranKader::class, 'id_jadwal', 'id_jadwal');
    }

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class, 'id_jadwal', 'id_jadwal');
    }

    public function pmt()
    {
        return $this->hasMany(PemberianPmt::class, 'id_jadwal', 'id_jadwal');
    }

    public function penyuluhan()
    {
        return $this->hasMany(Penyuluhan::class, 'id_jadwal', 'id_jadwal');
    }
}
