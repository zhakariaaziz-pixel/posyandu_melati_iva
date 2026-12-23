<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatPenyakitPeserta extends Model
{
    protected $table = 'riwayat_penyakit_peserta';
    protected $primaryKey = 'id_riwayat_penyakit';

    protected $fillable = [
        'id_peserta',
        'id_jenis_penyakit',
        'sumber_riwayat',
        'keterangan',
        'tanggal_dicatat',
        'created_by',
    ];

    protected function casts(): array
    {
        return ['tanggal_dicatat' => 'date'];
    }

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'id_peserta', 'id_peserta');
    }

    public function jenisPenyakit()
    {
        return $this->belongsTo(JenisPenyakit::class, 'id_jenis_penyakit', 'id_jenis_penyakit');
    }
}
