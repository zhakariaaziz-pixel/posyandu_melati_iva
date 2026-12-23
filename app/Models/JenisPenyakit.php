<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisPenyakit extends Model
{
    public $timestamps = false;
    protected $table = 'jenis_penyakit';
    protected $primaryKey = 'id_jenis_penyakit';

    protected $fillable = ['kode_penyakit', 'nama_penyakit', 'keterangan'];
}
