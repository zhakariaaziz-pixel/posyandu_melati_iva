<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Peserta extends Model
{
    use SoftDeletes;

    protected $table = 'peserta';
    protected $primaryKey = 'id_peserta';

    protected $fillable = [
        'id_kategori_saat_ini',
        'sync_id',
        'nomor_identitas_peserta',
        'nik',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'no_telepon',
        'dusun',
        'rt',
        'rw',
        'desa_kelurahan',
        'kecamatan',
        'nama_orang_tua_wali',
        'berat_badan_lahir_gram',
        'panjang_badan_lahir_cm',
        'status_perkawinan',
        'pekerjaan',
        'status_peserta',
        'status_sinkronisasi',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'panjang_badan_lahir_cm' => 'decimal:2',
        ];
    }

    public function getUmurBulanAttribute(): int
    {
        return (int) $this->tanggal_lahir?->diffInMonths(Carbon::now());
    }

    public function getUmurTahunAttribute(): int
    {
        return (int) $this->tanggal_lahir?->diffInYears(Carbon::now());
    }

    public function getNikMaskedAttribute(): string
    {
        if (! $this->nik) {
            return 'Belum ada';
        }
        return str_repeat('•', max(0, strlen($this->nik) - 4)) . substr($this->nik, -4);
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriPeserta::class, 'id_kategori_saat_ini', 'id_kategori');
    }

    public function riwayatPenyakit()
    {
        return $this->hasMany(RiwayatPenyakitPeserta::class, 'id_peserta', 'id_peserta');
    }

    public function riwayatKehamilan()
    {
        return $this->hasMany(RiwayatKehamilan::class, 'id_peserta', 'id_peserta')->orderByDesc('kehamilan_ke');
    }

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class, 'id_peserta', 'id_peserta')->orderByDesc('tanggal_kunjungan');
    }

    public function kehadiran()
    {
        return $this->hasMany(KehadiranPeserta::class, 'id_peserta', 'id_peserta');
    }
}
