<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungan', function (Blueprint $table) {
            $table->id('id_kunjungan');
            $table->char('sync_id', 36)->unique('uq_kunjungan_sync');
            $table->unsignedBigInteger('id_peserta');
            $table->unsignedTinyInteger('id_kategori_saat_kunjungan');
            $table->unsignedBigInteger('id_jadwal')->nullable();
            $table->unsignedBigInteger('id_kader_pencatat')->nullable();
            $table->date('tanggal_kunjungan');
            $table->enum('tempat_layanan', ['posyandu', 'kunjungan_rumah', 'lainnya'])->default('posyandu');
            $table->unsignedSmallInteger('umur_bulan_saat_kunjungan')->nullable();
            $table->unsignedTinyInteger('umur_tahun_saat_kunjungan')->nullable();
            $table->text('keluhan_umum')->nullable();
            $table->text('catatan_kunjungan')->nullable();
            $table->enum('status_sinkronisasi', ['pending', 'synced', 'failed'])->default('synced');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['id_peserta', 'tanggal_kunjungan'], 'idx_kunjungan_peserta_tgl');
            $table->index(['id_kategori_saat_kunjungan', 'tanggal_kunjungan'], 'idx_kunjungan_kat_tgl');
            $table->index('id_jadwal', 'idx_kunjungan_jadwal');
            $table->index('tanggal_kunjungan', 'idx_kunjungan_tanggal');
            $table->index('status_sinkronisasi', 'idx_kunjungan_sync_status');

            $table->foreign('id_peserta', 'fk_kunjungan_peserta')
                ->references('id_peserta')->on('peserta')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('id_kategori_saat_kunjungan', 'fk_kunjungan_kategori')
                ->references('id_kategori')->on('kategori_peserta')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('id_jadwal', 'fk_kunjungan_jadwal')
                ->references('id_jadwal')->on('jadwal_kegiatan')
                ->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('id_kader_pencatat', 'fk_kunjungan_kader')
                ->references('id_kader')->on('kader')
                ->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('created_by', 'fk_kunjungan_created_by')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('updated_by', 'fk_kunjungan_updated_by')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
        });

        Schema::create('pemeriksaan_bayi_balita', function (Blueprint $table) {
            $table->id('id_pemeriksaan_balita');
            $table->char('sync_id', 36)->unique('uq_periksa_balita_sync');
            $table->unsignedBigInteger('id_kunjungan')->unique('uq_periksa_balita_kunjungan');
            $table->decimal('berat_badan_kg', 5, 2)->nullable();
            $table->decimal('panjang_tinggi_badan_cm', 5, 2)->nullable();
            $table->enum('cara_ukur_tb', ['telentang', 'berdiri'])->nullable();
            $table->decimal('lingkar_kepala_cm', 5, 2)->nullable();
            $table->decimal('lila_cm', 5, 2)->nullable();
            $table->enum('status_pertumbuhan_bb', ['naik', 'tidak_naik', 'bb_tetap', 'bb_turun', 'tidak_adekuat', 'bgm', 'bb_lebih_oranye', 'baru'])->nullable();
            $table->enum('status_bb_u', ['gizi_buruk', 'gizi_kurang', 'gizi_baik', 'berisiko_gizi_lebih', 'gizi_lebih', 'obesitas'])->nullable();
            $table->enum('status_pb_tb_u', ['sangat_pendek', 'pendek', 'normal', 'tinggi'])->nullable();
            $table->enum('status_bb_pb_tb', ['gizi_buruk', 'gizi_kurang', 'gizi_baik', 'berisiko_gizi_lebih', 'gizi_lebih', 'obesitas'])->nullable();
            $table->enum('status_imt_u_5_6_thn', ['gizi_buruk', 'gizi_kurang', 'gizi_baik', 'berisiko_gizi_lebih', 'gizi_lebih', 'obesitas'])->nullable();
            $table->enum('status_lingkar_kepala', ['kurang_dari_normal', 'normal', 'melebihi_normal'])->nullable();
            $table->enum('status_lila', ['hijau', 'merah'])->nullable();
            $table->enum('hasil_perkembangan', ['lengkap', 'tidak_lengkap'])->nullable();
            $table->text('catatan_pemantauan_pertumbuhan')->nullable();
            $table->enum('asi_eksklusif', ['ya', 'tidak'])->nullable();
            $table->enum('mp_asi_sesuai', ['ya', 'tidak'])->nullable();
            $table->string('keterangan_mp_asi', 255)->nullable();
            $table->boolean('tbc_batuk_terus_menerus')->nullable();
            $table->boolean('tbc_demam_2_minggu')->nullable();
            $table->boolean('tbc_bb_tidak_naik_turun')->nullable();
            $table->boolean('tbc_kontak_erat')->nullable();
            $table->boolean('indikasi_rujuk_tbc')->default(false);
            $table->boolean('pemberian_obat_cacing')->nullable();
            $table->enum('patuh_mt_pangan_lokal', ['ya', 'tidak'])->nullable();
            $table->string('porsi_mt_pangan_lokal', 100)->nullable();
            $table->boolean('gejala_sakit')->nullable();
            $table->text('keterangan_gejala_sakit')->nullable();
            $table->text('keluhan')->nullable();
            $table->enum('status_sinkronisasi', ['pending', 'synced', 'failed'])->default('synced');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status_bb_pb_tb', 'idx_periksa_balita_gizi');
            $table->index('indikasi_rujuk_tbc', 'idx_periksa_balita_tbc');

            $table->foreign('id_kunjungan', 'fk_periksa_balita_kunjungan')
                ->references('id_kunjungan')->on('kunjungan')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('created_by', 'fk_periksa_balita_created')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('updated_by', 'fk_periksa_balita_updated')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
        });

        Schema::create('pemeriksaan_ibu_hamil', function (Blueprint $table) {
            $table->id('id_pemeriksaan_bumil');
            $table->char('sync_id', 36)->unique('uq_periksa_bumil_sync');
            $table->unsignedBigInteger('id_kunjungan')->unique('uq_periksa_bumil_kunjungan');
            $table->unsignedBigInteger('id_kehamilan');
            $table->unsignedTinyInteger('usia_kehamilan_minggu')->nullable();
            $table->decimal('berat_badan_kg', 5, 2)->nullable();
            $table->decimal('tinggi_badan_cm', 5, 2)->nullable();
            $table->unsignedSmallInteger('tekanan_darah_sistolik')->nullable();
            $table->unsignedSmallInteger('tekanan_darah_diastolik')->nullable();
            $table->decimal('lila_cm', 5, 2)->nullable();
            $table->text('hasil_pemeriksaan_kehamilan')->nullable();
            $table->text('keluhan_kehamilan')->nullable();
            $table->enum('konsumsi_ttd', ['ya', 'tidak'])->nullable();
            $table->unsignedTinyInteger('jumlah_ttd_diberikan')->nullable();
            $table->enum('status_risiko_kehamilan', ['normal', 'kek', 'anemia', 'risiko_tinggi', 'perlu_evaluasi'])->nullable();
            $table->text('keterangan_risiko')->nullable();
            $table->enum('status_sinkronisasi', ['pending', 'synced', 'failed'])->default('synced');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('id_kehamilan', 'idx_periksa_bumil_kehamilan');
            $table->index('status_risiko_kehamilan', 'idx_periksa_bumil_risiko');

            $table->foreign('id_kunjungan', 'fk_periksa_bumil_kunjungan')
                ->references('id_kunjungan')->on('kunjungan')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('id_kehamilan', 'fk_periksa_bumil_kehamilan')
                ->references('id_kehamilan')->on('riwayat_kehamilan')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('created_by', 'fk_periksa_bumil_created')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('updated_by', 'fk_periksa_bumil_updated')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
        });

        Schema::create('pemeriksaan_lansia', function (Blueprint $table) {
            $table->id('id_pemeriksaan_lansia');
            $table->char('sync_id', 36)->unique('uq_periksa_lansia_sync');
            $table->unsignedBigInteger('id_kunjungan')->unique('uq_periksa_lansia_kunjungan');
            $table->decimal('berat_badan_kg', 5, 2)->nullable();
            $table->decimal('tinggi_badan_cm', 5, 2)->nullable();
            $table->decimal('imt', 5, 2)->nullable();
            $table->enum('status_imt', ['normal', 'risiko_kurus', 'risiko_lebih'])->nullable();
            $table->decimal('lingkar_perut_cm', 5, 2)->nullable();
            $table->decimal('lila_cm', 5, 2)->nullable();
            $table->unsignedSmallInteger('tekanan_darah_sistolik')->nullable();
            $table->unsignedSmallInteger('tekanan_darah_diastolik')->nullable();
            $table->enum('status_tekanan_darah', ['normal', 'risiko'])->nullable();
            $table->decimal('kadar_gula_darah_mg_dl', 6, 2)->nullable();
            $table->enum('status_gula_darah', ['normal', 'risiko', 'tidak_diperiksa'])->nullable();
            $table->boolean('tbc_batuk_terus_menerus')->nullable();
            $table->boolean('tbc_demam_2_minggu')->nullable();
            $table->boolean('tbc_bb_tetap_turun')->nullable();
            $table->boolean('tbc_kontak_erat')->nullable();
            $table->enum('status_skrining_tbc', ['normal', 'risiko', 'tidak_diperiksa'])->nullable();
            $table->boolean('risiko_merokok')->nullable();
            $table->boolean('risiko_tinggi_gula')->nullable();
            $table->boolean('risiko_tinggi_garam')->nullable();
            $table->boolean('risiko_tinggi_lemak')->nullable();
            $table->enum('status_risiko', ['rendah', 'sedang', 'tinggi', 'perlu_evaluasi'])->nullable();
            $table->text('catatan_risiko')->nullable();
            $table->text('keluhan')->nullable();
            $table->enum('status_sinkronisasi', ['pending', 'synced', 'failed'])->default('synced');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status_tekanan_darah', 'idx_periksa_lansia_td');
            $table->index('status_skrining_tbc', 'idx_periksa_lansia_tbc');
            $table->index('status_risiko', 'idx_periksa_lansia_risiko');

            $table->foreign('id_kunjungan', 'fk_periksa_lansia_kunjungan')
                ->references('id_kunjungan')->on('kunjungan')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('created_by', 'fk_periksa_lansia_created')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('updated_by', 'fk_periksa_lansia_updated')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
        });

        Schema::create('pemeriksaan_indera', function (Blueprint $table) {
            $table->id('id_pemeriksaan_indera');
            $table->char('sync_id', 36)->unique('uq_indera_sync');
            $table->unsignedBigInteger('id_kunjungan')->unique('uq_indera_kunjungan');
            $table->enum('penglihatan_mata_kanan', ['normal', 'gangguan', 'tidak_diperiksa'])->nullable();
            $table->enum('penglihatan_mata_kiri', ['normal', 'gangguan', 'tidak_diperiksa'])->nullable();
            $table->enum('pendengaran_telinga_kanan', ['normal', 'gangguan', 'tidak_diperiksa'])->nullable();
            $table->enum('pendengaran_telinga_kiri', ['normal', 'gangguan', 'tidak_diperiksa'])->nullable();
            $table->text('catatan_indera')->nullable();
            $table->enum('status_sinkronisasi', ['pending', 'synced', 'failed'])->default('synced');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_kunjungan', 'fk_indera_kunjungan')
                ->references('id_kunjungan')->on('kunjungan')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('created_by', 'fk_indera_created')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('updated_by', 'fk_indera_updated')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
        });

        Schema::create('skrining_ppok_puma', function (Blueprint $table) {
            $table->id('id_skrining_puma');
            $table->char('sync_id', 36)->unique('uq_puma_sync');
            $table->unsignedBigInteger('id_kunjungan')->unique('uq_puma_kunjungan');
            $table->enum('jenis_kelamin_saat_skrining', ['L', 'P']);
            $table->unsignedTinyInteger('skor_jenis_kelamin');
            $table->unsignedTinyInteger('usia_saat_skrining');
            $table->unsignedTinyInteger('skor_usia');
            $table->enum('riwayat_merokok', ['tidak', 'kurang_20_bks_th', '20_30_bks_th', 'lebih_30_bks_th']);
            $table->unsignedTinyInteger('jumlah_rokok_per_hari')->nullable();
            $table->unsignedTinyInteger('skor_merokok');
            $table->boolean('napas_pendek_jalan_cepat')->default(false);
            $table->boolean('dahak_tanpa_flu')->default(false);
            $table->boolean('batuk_tanpa_flu')->default(false);
            $table->boolean('pernah_spirometri_peakflow')->default(false);
            $table->text('riwayat_penyakit_terkait')->nullable();
            $table->unsignedTinyInteger('total_skor_puma');
            $table->enum('kategori_risiko_puma', ['rendah', 'tinggi']);
            $table->text('catatan')->nullable();
            $table->enum('status_sinkronisasi', ['pending', 'synced', 'failed'])->default('synced');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('kategori_risiko_puma', 'idx_puma_risiko');

            $table->foreign('id_kunjungan', 'fk_puma_kunjungan')
                ->references('id_kunjungan')->on('kunjungan')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('created_by', 'fk_puma_created')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('updated_by', 'fk_puma_updated')
                ->references('id_pengguna')->on('pengguna')
                ->nullOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skrining_ppok_puma');
        Schema::dropIfExists('pemeriksaan_indera');
        Schema::dropIfExists('pemeriksaan_lansia');
        Schema::dropIfExists('pemeriksaan_ibu_hamil');
        Schema::dropIfExists('pemeriksaan_bayi_balita');
        Schema::dropIfExists('kunjungan');
    }
};
