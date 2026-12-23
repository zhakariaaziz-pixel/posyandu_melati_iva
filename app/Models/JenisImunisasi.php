<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisImunisasi extends Model
{
    public $timestamps = false;
    protected $table = 'jenis_imunisasi';
    protected $primaryKey = 'id_jenis_imunisasi';

    protected $fillable = ['kode_imunisasi', 'nama_imunisasi', 'usia_anjuran_bulan', 'keterangan', 'status_aktif'];

    protected function casts(): array
    {
        return ['status_aktif' => 'boolean'];
    }
}
