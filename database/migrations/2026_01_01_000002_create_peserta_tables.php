<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peserta', function (Blueprint $table) {
            $table->id('id_peserta');
            $table->unsignedTinyInteger('id_kategori_saat_ini');
            $table->char('sync_id', 36)->unique('uq_peserta_sync');
            $table->string('nomor_identitas_peserta', 30)->unique('uq_peserta_nomor_id');
            $table->string('nik', 16)->nullable()->unique('uq_peserta_nik');
            $table->string('nama_lengkap', 120);
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir', 80)->nullable();
            $table->date('tanggal_lahir');
            $table->text('alamat')->nullable();
            $table->string('no_telepon', 20)->nullable();
            $table->string('dusun', 80)->nullable();
            $table->string('rt', 5)->nullable();
            $table->string('rw', 5)->nullable();
            $table->string('desa_kelurahan', 80)->nullable();
            $table->string('kecamatan', 80)->nullable();
            $table->string('nama_orang_tua_wali', 120)->nullable();
            $table->unsignedSmallInteger('berat_badan_lahir_gram')->nullable();
            $table->decimal('panjang_badan_lahir_cm', 5, 2)->nullable();
            $table->enum('status_perkawinan', ['menikah', 'tidak_menikah', 'cerai_hidup', 'cerai_mati'])->nullable();
            $table->string('pekerjaan', 80)->nullable();
            $table->enum('status_peserta', ['aktif', 'pindah', 'meninggal', 'nonaktif'])->default('aktif');
            $table->enum('status_sinkronisasi', ['pending', 'synced', 'failed'])->default('synced');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('id_kategori_saat_ini', 'idx_peserta_kategori');
            $table->index('nama_lengkap', 'idx_peserta_nama');
            $table->index(['rt', 'rw'], 'idx_peserta_rt_rw');
            $table->index('status_peserta', 'idx_peserta_status');
            $table->index('status_sinkronisasi', 'idx_peserta_sync_status');

            $table->foreign('id_kategori_saat_ini', 'fk_peserta_kategori')
                ->references('id_kategori')->on('kategori_peserta')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('created_by', 'fk_peserta_created_by')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('updated_by', 'fk_peserta_updated_by')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
        });

        Schema::create('riwayat_penyakit_peserta', function (Blueprint $table) {
            $table->id('id_riwayat_penyakit');
            $table->unsignedBigInteger('id_peserta');
            $table->unsignedSmallInteger('id_jenis_penyakit');
            $table->enum('sumber_riwayat', ['pribadi', 'keluarga']);
            $table->string('keterangan', 255)->nullable();
            $table->date('tanggal_dicatat');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->unique(['id_peserta', 'id_jenis_penyakit', 'sumber_riwayat'], 'uq_riw_penyakit_peserta');
            $table->index('id_jenis_penyakit', 'idx_riw_penyakit_jenis');

            $table->foreign('id_peserta', 'fk_riw_penyakit_peserta')
                ->references('id_peserta')->on('peserta')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('id_jenis_penyakit', 'fk_riw_penyakit_jenis')
                ->references('id_jenis_penyakit')->on('jenis_penyakit')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('created_by', 'fk_riw_penyakit_created_by')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
        });

        Schema::create('riwayat_kehamilan', function (Blueprint $table) {
            $table->id('id_kehamilan');
            $table->char('sync_id', 36)->unique('uq_kehamilan_sync');
            $table->unsignedBigInteger('id_peserta');
            $table->unsignedTinyInteger('kehamilan_ke');
            $table->unsignedTinyInteger('gravida')->nullable();
            $table->unsignedTinyInteger('partus')->nullable();
            $table->unsignedTinyInteger('abortus')->nullable();
            $table->date('hpht')->nullable();
            $table->date('hpl')->nullable();
            $table->decimal('tinggi_badan_awal_cm', 5, 2)->nullable();
            $table->enum('status_kehamilan', ['berjalan', 'melahirkan', 'keguguran', 'pindah'])->default('berjalan');
            $table->date('tanggal_selesai')->nullable();
            $table->text('catatan_riwayat')->nullable();
            $table->enum('status_sinkronisasi', ['pending', 'synced', 'failed'])->default('synced');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id_peserta', 'kehamilan_ke'], 'uq_kehamilan_urutan');
            $table->index('status_kehamilan', 'idx_kehamilan_status');

            $table->foreign('id_peserta', 'fk_kehamilan_peserta')
                ->references('id_peserta')->on('peserta')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('created_by', 'fk_kehamilan_created_by')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('updated_by', 'fk_kehamilan_updated_by')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_kehamilan');
        Schema::dropIfExists('riwayat_penyakit_peserta');
        Schema::dropIfExists('peserta');
    }
};
