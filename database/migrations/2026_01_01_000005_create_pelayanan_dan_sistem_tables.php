<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_imunisasi', function (Blueprint $table) {
            $table->id('id_riwayat_imunisasi');
            $table->char('sync_id', 36)->unique('uq_riw_imunisasi_sync');
            $table->unsignedBigInteger('id_kunjungan');
            $table->unsignedSmallInteger('id_jenis_imunisasi');
            $table->date('tanggal_imunisasi');
            $table->enum('status_kelengkapan', ['diberikan', 'lengkap', 'belum_lengkap'])->default('diberikan');
            $table->string('nama_petugas', 100)->nullable();
            $table->text('catatan')->nullable();
            $table->enum('status_sinkronisasi', ['pending', 'synced', 'failed'])->default('synced');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->unique(['id_kunjungan', 'id_jenis_imunisasi'], 'uq_riw_imunisasi_unik');
            $table->index('id_jenis_imunisasi', 'idx_riw_imunisasi_jenis');

            $table->foreign('id_kunjungan', 'fk_riw_imunisasi_kunjungan')
                ->references('id_kunjungan')->on('kunjungan')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('id_jenis_imunisasi', 'fk_riw_imunisasi_jenis')
                ->references('id_jenis_imunisasi')->on('jenis_imunisasi')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('created_by', 'fk_riw_imunisasi_created')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
        });

        Schema::create('pemberian_vitamin', function (Blueprint $table) {
            $table->id('id_pemberian_vitamin');
            $table->char('sync_id', 36)->unique('uq_vitamin_sync');
            $table->unsignedBigInteger('id_kunjungan');
            $table->enum('jenis_vitamin', ['vitamin_a_biru', 'vitamin_a_merah', 'lainnya']);
            $table->string('dosis', 50)->nullable();
            $table->date('tanggal_pemberian');
            $table->text('catatan')->nullable();
            $table->enum('status_sinkronisasi', ['pending', 'synced', 'failed'])->default('synced');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index('id_kunjungan', 'idx_vitamin_kunjungan');
            $table->index('tanggal_pemberian', 'idx_vitamin_tanggal');

            $table->foreign('id_kunjungan', 'fk_vitamin_kunjungan')
                ->references('id_kunjungan')->on('kunjungan')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('created_by', 'fk_vitamin_created')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
        });

        Schema::create('pemberian_pmt', function (Blueprint $table) {
            $table->id('id_pemberian_pmt');
            $table->char('sync_id', 36)->unique('uq_pmt_sync');
            $table->unsignedBigInteger('id_kunjungan')->nullable();
            $table->unsignedBigInteger('id_jadwal')->nullable();
            $table->enum('jenis_pmt', ['penyuluhan', 'pemulihan_pangan_lokal']);
            $table->string('nama_menu_pmt', 150);
            $table->decimal('jumlah_porsi', 5, 2)->nullable();
            $table->enum('patuh_konsumsi', ['ya', 'tidak'])->nullable();
            $table->date('tanggal_pemberian');
            $table->text('catatan')->nullable();
            $table->enum('status_sinkronisasi', ['pending', 'synced', 'failed'])->default('synced');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index('id_kunjungan', 'idx_pmt_kunjungan');
            $table->index('id_jadwal', 'idx_pmt_jadwal');
            $table->index('tanggal_pemberian', 'idx_pmt_tanggal');

            $table->foreign('id_kunjungan', 'fk_pmt_kunjungan')
                ->references('id_kunjungan')->on('kunjungan')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('id_jadwal', 'fk_pmt_jadwal')
                ->references('id_jadwal')->on('jadwal_kegiatan')
                ->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('created_by', 'fk_pmt_created')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
        });

        Schema::create('penyuluhan', function (Blueprint $table) {
            $table->id('id_penyuluhan');
            $table->char('sync_id', 36)->unique('uq_penyuluhan_sync');
            $table->unsignedBigInteger('id_kunjungan')->nullable();
            $table->unsignedBigInteger('id_jadwal')->nullable();
            $table->unsignedBigInteger('id_kader_pemberi')->nullable();
            $table->string('topik_penyuluhan', 200);
            $table->text('ringkasan_materi')->nullable();
            $table->date('tanggal_penyuluhan');
            $table->enum('status_sinkronisasi', ['pending', 'synced', 'failed'])->default('synced');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index('id_kunjungan', 'idx_penyuluhan_kunjungan');
            $table->index('id_jadwal', 'idx_penyuluhan_jadwal');
            $table->index('id_kader_pemberi', 'idx_penyuluhan_kader');

            $table->foreign('id_kunjungan', 'fk_penyuluhan_kunjungan')
                ->references('id_kunjungan')->on('kunjungan')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('id_jadwal', 'fk_penyuluhan_jadwal')
                ->references('id_jadwal')->on('jadwal_kegiatan')
                ->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('id_kader_pemberi', 'fk_penyuluhan_kader')
                ->references('id_kader')->on('kader')
                ->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('created_by', 'fk_penyuluhan_created')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
        });

        Schema::create('rujukan', function (Blueprint $table) {
            $table->id('id_rujukan');
            $table->char('sync_id', 36)->unique('uq_rujukan_sync');
            $table->unsignedBigInteger('id_kunjungan');
            $table->enum('sumber_rujukan', ['bayi_balita', 'ibu_hamil', 'lansia_bulanan', 'indera', 'ppok_puma', 'lainnya']);
            $table->enum('fasilitas_tujuan', ['pustu', 'puskesmas', 'rumah_sakit', 'lainnya'])->default('puskesmas');
            $table->string('nama_fasilitas', 150)->nullable();
            $table->text('alasan_rujukan');
            $table->date('tanggal_rujukan');
            $table->enum('status_tindak_lanjut', ['dirujuk', 'sudah_datang', 'selesai', 'batal'])->default('dirujuk');
            $table->text('catatan_tindak_lanjut')->nullable();
            $table->enum('status_sinkronisasi', ['pending', 'synced', 'failed'])->default('synced');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('id_kunjungan', 'idx_rujukan_kunjungan');
            $table->index('status_tindak_lanjut', 'idx_rujukan_status');
            $table->index('tanggal_rujukan', 'idx_rujukan_tanggal');

            $table->foreign('id_kunjungan', 'fk_rujukan_kunjungan')
                ->references('id_kunjungan')->on('kunjungan')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('created_by', 'fk_rujukan_created')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('updated_by', 'fk_rujukan_updated')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
        });

        Schema::create('audit_log', function (Blueprint $table) {
            $table->id('id_log');
            $table->unsignedBigInteger('id_pengguna')->nullable();
            $table->string('nama_tabel', 64);
            $table->unsignedBigInteger('id_rekaman');
            $table->enum('aksi', ['INSERT', 'UPDATE', 'DELETE', 'SOFT_DELETE', 'LOGIN', 'LOGOUT']);
            $table->longText('data_lama')->nullable();
            $table->longText('data_baru')->nullable();
            $table->string('alamat_ip', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->dateTime('waktu_aksi')->useCurrent();

            $table->index('id_pengguna', 'idx_audit_pengguna');
            $table->index(['nama_tabel', 'id_rekaman'], 'idx_audit_tabel_rekaman');
            $table->index('waktu_aksi', 'idx_audit_waktu');

            $table->foreign('id_pengguna', 'fk_audit_pengguna')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
        });

        Schema::create('sinkronisasi_data', function (Blueprint $table) {
            $table->id('id_sinkronisasi');
            $table->char('sync_id', 36);
            $table->unsignedBigInteger('id_pengguna')->nullable();
            $table->string('perangkat_id', 100)->nullable();
            $table->string('nama_tabel', 64);
            $table->string('id_rekaman_lokal', 64)->nullable();
            $table->unsignedBigInteger('id_rekaman_server')->nullable();
            $table->enum('operasi', ['INSERT', 'UPDATE', 'SOFT_DELETE']);
            $table->longText('payload_data')->nullable();
            $table->enum('status_sinkronisasi', ['pending', 'synced', 'failed', 'conflict'])->default('pending');
            $table->text('pesan_error')->nullable();
            $table->dateTime('waktu_dibuat_client')->nullable();
            $table->dateTime('waktu_sinkron')->nullable();
            $table->timestamps();

            $table->unique(['sync_id', 'nama_tabel', 'operasi'], 'uq_sinkron_transaksi');
            $table->index('status_sinkronisasi', 'idx_sinkron_status');
            $table->index('id_pengguna', 'idx_sinkron_pengguna');

            $table->foreign('id_pengguna', 'fk_sinkron_pengguna')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sinkronisasi_data');
        Schema::dropIfExists('audit_log');
        Schema::dropIfExists('rujukan');
        Schema::dropIfExists('penyuluhan');
        Schema::dropIfExists('pemberian_pmt');
        Schema::dropIfExists('pemberian_vitamin');
        Schema::dropIfExists('riwayat_imunisasi');
    }
};
