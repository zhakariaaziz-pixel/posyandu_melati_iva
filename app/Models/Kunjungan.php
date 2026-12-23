<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kunjungan extends Model
{
    use SoftDeletes;

    protected $table = 'kunjungan';
    protected $primaryKey = 'id_kunjungan';

    protected $fillable = [
        'sync_id', 'id_peserta', 'id_kategori_saat_kunjungan', 'id_jadwal',
        'id_kader_pencatat', 'tanggal_kunjungan', 'tempat_layanan',
        'umur_bulan_saat_kunjungan', 'umur_tahun_saat_kunjungan',
        'keluhan_umum', 'catatan_kunjungan', 'status_sinkronisasi',
        'created_by', 'updated_by',
    ];

    protected function casts(): array
    {
        return ['tanggal_kunjungan' => 'date'];
    }

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'id_peserta', 'id_peserta');
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriPeserta::class, 'id_kategori_saat_kunjungan', 'id_kategori');
    }

    public function jadwal()
    {
        return $this->belongsTo(JadwalKegiatan::class, 'id_jadwal', 'id_jadwal');
    }

    public function kaderPencatat()
    {
        return $this->belongsTo(Kader::class, 'id_kader_pencatat', 'id_kader');
    }

    public function pemeriksaanBayiBalita()
    {
        return $this->hasOne(PemeriksaanBayiBalita::class, 'id_kunjungan', 'id_kunjungan');
    }

    public function pemeriksaanIbuHamil()
    {
        return $this->hasOne(PemeriksaanIbuHamil::class, 'id_kunjungan', 'id_kunjungan');
    }

    public function pemeriksaanLansia()
    {
        return $this->hasOne(PemeriksaanLansia::class, 'id_kunjungan', 'id_kunjungan');
    }

    public function pemeriksaanIndera()
    {
        return $this->hasOne(PemeriksaanIndera::class, 'id_kunjungan', 'id_kunjungan');
    }

    public function skriningPuma()
    {
        return $this->hasOne(SkriningPpokPuma::class, 'id_kunjungan', 'id_kunjungan');
    }

    public function imunisasi()
    {
        return $this->hasMany(RiwayatImunisasi::class, 'id_kunjungan', 'id_kunjungan');
    }

    public function vitamin()
    {
        return $this->hasMany(PemberianVitamin::class, 'id_kunjungan', 'id_kunjungan');
    }

    public function pmt()
    {
        return $this->hasMany(PemberianPmt::class, 'id_kunjungan', 'id_kunjungan');
    }

    public function penyuluhan()
    {
        return $this->hasMany(Penyuluhan::class, 'id_kunjungan', 'id_kunjungan');
    }

    public function rujukan()
    {
        return $this->hasMany(Rujukan::class, 'id_kunjungan', 'id_kunjungan');
    }
}
