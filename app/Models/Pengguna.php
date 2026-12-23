<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';

    protected $fillable = [
        'username',
        'password_hash',
        'nama_lengkap',
        'peran',
        'status_aktif',
        'last_login_at',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'status_aktif' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function isAdmin(): bool
    {
        return $this->peran === 'admin';
    }

    public function isKader(): bool
    {
        return $this->peran === 'kader';
    }

    public function kader()
    {
        return $this->hasOne(Kader::class, 'id_pengguna', 'id_pengguna');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class, 'id_pengguna', 'id_pengguna');
    }
}
