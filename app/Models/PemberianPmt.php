<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemberianPmt extends Model
{
    protected $table = 'pemberian_pmt';
    protected $primaryKey = 'id_pemberian_pmt';

    protected $fillable = [
        'sync_id', 'id_kunjungan', 'id_jadwal', 'jenis_pmt', 'nama_menu_pmt',
        'jumlah_porsi', 'patuh_konsumsi', 'tanggal_pemberian', 'catatan',
        'status_sinkronisasi', 'created_by',
    ];

    protected function casts(): array
    {
        return ['tanggal_pemberian' => 'date', 'jumlah_porsi' => 'decimal:2'];
    }

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'id_kunjungan', 'id_kunjungan');
    }

    public function jadwal()
    {
        return $this->belongsTo(JadwalKegiatan::class, 'id_jadwal', 'id_jadwal');
    }
}
