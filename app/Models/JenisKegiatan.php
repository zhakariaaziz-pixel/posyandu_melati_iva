<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisKegiatan extends Model
{
    public $timestamps = false;
    protected $table = 'jenis_kegiatan';
    protected $primaryKey = 'id_jenis_kegiatan';

    protected $fillable = ['kode_kegiatan', 'nama_kegiatan', 'deskripsi', 'status_aktif'];

    protected function casts(): array
    {
        return ['status_aktif' => 'boolean'];
    }
}
