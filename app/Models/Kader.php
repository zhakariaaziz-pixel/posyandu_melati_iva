<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kader extends Model
{
    use SoftDeletes;

    protected $table = 'kader';
    protected $primaryKey = 'id_kader';

    protected $fillable = [
        'id_pengguna',
        'kode_kader',
        'nama_kader',
        'jenis_kelamin',
        'no_hp',
        'alamat',
        'jabatan',
        'tanggal_bergabung',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_bergabung' => 'date',
            'status_aktif' => 'boolean',
        ];
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function kehadiran()
    {
        return $this->hasMany(KehadiranKader::class, 'id_kader', 'id_kader');
    }

    public function kunjunganDicatat()
    {
        return $this->hasMany(Kunjungan::class, 'id_kader_pencatat', 'id_kader');
    }
}
