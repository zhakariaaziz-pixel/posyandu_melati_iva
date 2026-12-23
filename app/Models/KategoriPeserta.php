<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriPeserta extends Model
{
    public $timestamps = false;
    protected $table = 'kategori_peserta';
    protected $primaryKey = 'id_kategori';

    protected $fillable = [
        'kode_kategori',
        'nama_kategori',
        'usia_min_bulan',
        'usia_max_bulan',
        'keterangan',
    ];

    public function peserta()
    {
        return $this->hasMany(Peserta::class, 'id_kategori_saat_ini', 'id_kategori');
    }
}
