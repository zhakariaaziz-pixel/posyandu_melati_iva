<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_kegiatan', function (Blueprint $table) {
            $table->id('id_jadwal');
            $table->char('sync_id', 36)->unique('uq_jadwal_sync');
            $table->year('tahun');
            $table->unsignedTinyInteger('bulan');
            $table->string('nama_acara', 120);
            $table->date('tanggal_kegiatan');
            $table->time('waktu_mulai')->nullable();
            $table->time('waktu_selesai')->nullable();
            $table->string('lokasi', 120)->nullable();
            $table->enum('status_pelaksanaan', ['terjadwal', 'berlangsung', 'selesai', 'dibatalkan'])->default('terjadwal');
            $table->text('catatan_kegiatan')->nullable();
            $table->enum('status_sinkronisasi', ['pending', 'synced', 'failed'])->default('synced');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tahun', 'bulan'], 'idx_jadwal_periode');
            $table->index('tanggal_kegiatan', 'idx_jadwal_tanggal');

            $table->foreign('created_by', 'fk_jadwal_created_by')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('updated_by', 'fk_jadwal_updated_by')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
        });

        Schema::create('detail_kegiatan', function (Blueprint $table) {
            $table->id('id_detail_kegiatan');
            $table->unsignedBigInteger('id_jadwal');
            $table->unsignedSmallInteger('id_jenis_kegiatan');
            $table->boolean('status_terlaksana')->default(false);
            $table->unsignedSmallInteger('jumlah_sasaran')->nullable();
            $table->text('catatan_pelaksanaan')->nullable();
            $table->timestamps();

            $table->unique(['id_jadwal', 'id_jenis_kegiatan'], 'uq_detail_jadwal_jenis');
            $table->index('id_jenis_kegiatan', 'idx_detail_jenis');

            $table->foreign('id_jadwal', 'fk_detail_jadwal')
                ->references('id_jadwal')->on('jadwal_kegiatan')
                ->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('id_jenis_kegiatan', 'fk_detail_jenis_kegiatan')
                ->references('id_jenis_kegiatan')->on('jenis_kegiatan')
                ->restrictOnDelete()->cascadeOnUpdate();
        });

        Schema::create('kehadiran_peserta', function (Blueprint $table) {
            $table->id('id_kehadiran_peserta');
            $table->char('sync_id', 36)->unique('uq_hadir_peserta_sync');
            $table->unsignedBigInteger('id_jadwal');
            $table->unsignedBigInteger('id_peserta');
            $table->enum('status_hadir', ['hadir', 'izin', 'sakit', 'tidak_hadir'])->default('hadir');
            $table->dateTime('waktu_hadir')->nullable();
            $table->boolean('tanda_tangan')->default(false);
            $table->string('keterangan', 255)->nullable();
            $table->enum('status_sinkronisasi', ['pending', 'synced', 'failed'])->default('synced');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->unique(['id_jadwal', 'id_peserta'], 'uq_hadir_peserta_unik');
            $table->index('id_peserta', 'idx_hadir_peserta_peserta');

            $table->foreign('id_jadwal', 'fk_hadir_peserta_jadwal')
                ->references('id_jadwal')->on('jadwal_kegiatan')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('id_peserta', 'fk_hadir_peserta_peserta')
                ->references('id_peserta')->on('peserta')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('created_by', 'fk_hadir_peserta_created_by')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
        });

        Schema::create('kehadiran_kader', function (Blueprint $table) {
            $table->id('id_kehadiran_kader');
            $table->char('sync_id', 36)->unique('uq_hadir_kader_sync');
            $table->unsignedBigInteger('id_jadwal');
            $table->unsignedBigInteger('id_kader');
            $table->enum('status_hadir', ['hadir', 'izin', 'sakit', 'tidak_hadir'])->default('hadir');
            $table->string('tugas_meja', 50)->nullable();
            $table->string('keterangan', 255)->nullable();
            $table->enum('status_sinkronisasi', ['pending', 'synced', 'failed'])->default('synced');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->unique(['id_jadwal', 'id_kader'], 'uq_hadir_kader_unik');
            $table->index('id_kader', 'idx_hadir_kader_kader');

            $table->foreign('id_jadwal', 'fk_hadir_kader_jadwal')
                ->references('id_jadwal')->on('jadwal_kegiatan')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('id_kader', 'fk_hadir_kader_kader')
                ->references('id_kader')->on('kader')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('created_by', 'fk_hadir_kader_created_by')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kehadiran_kader');
        Schema::dropIfExists('kehadiran_peserta');
        Schema::dropIfExists('detail_kegiatan');
        Schema::dropIfExists('jadwal_kegiatan');
    }
};
