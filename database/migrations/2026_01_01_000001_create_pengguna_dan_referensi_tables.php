<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id('id_pengguna');
            $table->string('username', 50)->unique('uq_pengguna_username');
            $table->string('password_hash', 255);
            $table->string('nama_lengkap', 100);
            $table->enum('peran', ['admin', 'kader'])->default('kader');
            $table->boolean('status_aktif')->default(true);
            $table->rememberToken();
            $table->dateTime('last_login_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['peran', 'status_aktif'], 'idx_pengguna_peran_aktif');
        });

        Schema::create('kategori_peserta', function (Blueprint $table) {
            $table->tinyIncrements('id_kategori');
            $table->string('kode_kategori', 20)->unique('uq_kategori_kode');
            $table->string('nama_kategori', 30);
            $table->unsignedSmallInteger('usia_min_bulan')->nullable();
            $table->unsignedSmallInteger('usia_max_bulan')->nullable();
            $table->text('keterangan')->nullable();
        });

        Schema::create('jenis_imunisasi', function (Blueprint $table) {
            $table->smallIncrements('id_jenis_imunisasi');
            $table->string('kode_imunisasi', 20)->unique('uq_imunisasi_kode');
            $table->string('nama_imunisasi', 100);
            $table->unsignedSmallInteger('usia_anjuran_bulan')->nullable();
            $table->text('keterangan')->nullable();
            $table->boolean('status_aktif')->default(true);
        });

        Schema::create('jenis_penyakit', function (Blueprint $table) {
            $table->smallIncrements('id_jenis_penyakit');
            $table->string('kode_penyakit', 20)->unique('uq_penyakit_kode');
            $table->string('nama_penyakit', 100);
            $table->text('keterangan')->nullable();
        });

        Schema::create('jenis_kegiatan', function (Blueprint $table) {
            $table->smallIncrements('id_jenis_kegiatan');
            $table->string('kode_kegiatan', 30)->unique('uq_jenis_kegiatan_kode');
            $table->string('nama_kegiatan', 100);
            $table->text('deskripsi')->nullable();
            $table->boolean('status_aktif')->default(true);
        });

        Schema::create('kader', function (Blueprint $table) {
            $table->id('id_kader');
            $table->unsignedBigInteger('id_pengguna')->nullable()->unique('uq_kader_pengguna');
            $table->string('kode_kader', 20)->unique('uq_kader_kode');
            $table->string('nama_kader', 100);
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->string('jabatan', 50)->nullable();
            $table->date('tanggal_bergabung')->nullable();
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('status_aktif', 'idx_kader_status');
            $table->foreign('id_pengguna', 'fk_kader_pengguna')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kader');
        Schema::dropIfExists('jenis_kegiatan');
        Schema::dropIfExists('jenis_penyakit');
        Schema::dropIfExists('jenis_imunisasi');
        Schema::dropIfExists('kategori_peserta');
        Schema::dropIfExists('pengguna');
    }
};
