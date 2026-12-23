<?php

namespace Database\Seeders;

use App\Models\JadwalKegiatan;
use App\Models\Kader;
use App\Models\KehadiranKader;
use App\Models\KehadiranPeserta;
use App\Models\Kunjungan;
use App\Models\PemberianPmt;
use App\Models\PemberianVitamin;
use App\Models\PemeriksaanBayiBalita;
use App\Models\PemeriksaanIbuHamil;
use App\Models\PemeriksaanIndera;
use App\Models\PemeriksaanLansia;
use App\Models\Pengguna;
use App\Models\Penyuluhan;
use App\Models\Peserta;
use App\Models\RiwayatImunisasi;
use App\Models\RiwayatKehamilan;
use App\Models\RiwayatPenyakitPeserta;
use App\Models\Rujukan;
use App\Models\SkriningPpokPuma;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // Seluruh data di bawah adalah DATA PENGUJIAN FIKTIF [DUMMY], bukan data warga asli!
        $admin = Pengguna::firstOrCreate(
            ['username' => 'admin'],
            [
                'password_hash' => Hash::make('admin12345'),
                'nama_lengkap' => '[DEMO] Admin Posyandu',
                'peran' => 'admin',
                'status_aktif' => true,
            ]
        );

        $penggunaKader1 = Pengguna::firstOrCreate(
            ['username' => 'kader1'],
            [
                'password_hash' => Hash::make('kader12345'),
                'nama_lengkap' => '[DUMMY] Sari Wulandari',
                'peran' => 'kader',
                'status_aktif' => true,
            ]
        );

        $penggunaKader2 = Pengguna::firstOrCreate(
            ['username' => 'kader2'],
            [
                'password_hash' => Hash::make('kader12345'),
                'nama_lengkap' => '[DUMMY] Dewi Anggraini',
                'peran' => 'kader',
                'status_aktif' => true,
            ]
        );

        $kader1 = Kader::firstOrCreate(
            ['kode_kader' => 'KDR-001'],
            [
                'id_pengguna' => $penggunaKader1->id_pengguna,
                'nama_kader' => '[DUMMY] Sari Wulandari',
                'jenis_kelamin' => 'P',
                'no_hp' => '080000000001',
                'alamat' => 'Jl. Melati Contoh No. 1 [DUMMY]',
                'jabatan' => 'Ketua Kader',
                'tanggal_bergabung' => '2022-01-10',
                'status_aktif' => true,
            ]
        );

        $kader2 = Kader::firstOrCreate(
            ['kode_kader' => 'KDR-002'],
            [
                'id_pengguna' => $penggunaKader2->id_pengguna,
                'nama_kader' => '[DUMMY] Dewi Anggraini',
                'jenis_kelamin' => 'P',
                'no_hp' => '080000000002',
                'alamat' => 'Jl. Melati Contoh No. 2 [DUMMY]',
                'jabatan' => 'Kader Langkah 1 & 2',
                'tanggal_bergabung' => '2023-03-15',
                'status_aktif' => true,
            ]
        );

        if (Peserta::count() > 0) {
            return;
        }

        $bayi = Peserta::create([
            'id_kategori_saat_ini' => 1,
            'sync_id' => '11111111-1111-4111-8111-000000000001',
            'nomor_identitas_peserta' => 'PM4-2026-0001',
            'nik' => null, // Uji peserta tanpa NIK
            'nama_lengkap' => '[DUMMY] Bayi Aisyah',
            'jenis_kelamin' => 'P',
            'tempat_lahir' => 'Kota Contoh',
            'tanggal_lahir' => '2026-05-15',
            'alamat' => 'Jl. Melati Contoh No. 10',
            'no_telepon' => '080000000101',
            'dusun' => 'Dusun Contoh',
            'rt' => '001',
            'rw' => '001',
            'desa_kelurahan' => 'Kel. Contoh',
            'kecamatan' => 'Kec. Contoh',
            'nama_orang_tua_wali' => '[DUMMY] Ibu A / Bapak A',
            'berat_badan_lahir_gram' => 3100,
            'panjang_badan_lahir_cm' => 49.50,
            'status_peserta' => 'aktif',
            'created_by' => $penggunaKader1->id_pengguna,
        ]);

        $balita = Peserta::create([
            'id_kategori_saat_ini' => 2,
            'sync_id' => '11111111-1111-4111-8111-000000000002',
            'nomor_identitas_peserta' => 'PM4-2026-0002',
            'nik' => '9999000000000002',
            'nama_lengkap' => '[DUMMY] Balita Bima',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Kota Contoh',
            'tanggal_lahir' => '2024-09-10',
            'alamat' => 'Jl. Melati Contoh No. 12',
            'no_telepon' => '080000000102',
            'dusun' => 'Dusun Contoh',
            'rt' => '001',
            'rw' => '001',
            'desa_kelurahan' => 'Kel. Contoh',
            'kecamatan' => 'Kec. Contoh',
            'nama_orang_tua_wali' => '[DUMMY] Ibu B / Bapak B',
            'berat_badan_lahir_gram' => 3250,
            'panjang_badan_lahir_cm' => 50.00,
            'status_peserta' => 'aktif',
            'created_by' => $penggunaKader1->id_pengguna,
        ]);

        $bumil = Peserta::create([
            'id_kategori_saat_ini' => 3,
            'sync_id' => '11111111-1111-4111-8111-000000000003',
            'nomor_identitas_peserta' => 'PM4-2026-0003',
            'nik' => '9999000000000003',
            'nama_lengkap' => '[DUMMY] Ibu Citra',
            'jenis_kelamin' => 'P',
            'tempat_lahir' => 'Kota Contoh',
            'tanggal_lahir' => '1996-08-20',
            'alamat' => 'Jl. Melati Contoh No. 15',
            'no_telepon' => '080000000103',
            'dusun' => 'Dusun Contoh',
            'rt' => '002',
            'rw' => '001',
            'desa_kelurahan' => 'Kel. Contoh',
            'kecamatan' => 'Kec. Contoh',
            'status_perkawinan' => 'menikah',
            'pekerjaan' => 'Ibu Rumah Tangga',
            'status_peserta' => 'aktif',
            'created_by' => $penggunaKader1->id_pengguna,
        ]);

        $lansia1 = Peserta::create([
            'id_kategori_saat_ini' => 4,
            'sync_id' => '11111111-1111-4111-8111-000000000004',
            'nomor_identitas_peserta' => 'PM4-2026-0004',
            'nik' => '9999000000000004',
            'nama_lengkap' => '[DUMMY] Bapak Fajar',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Kota Contoh',
            'tanggal_lahir' => '1961-01-12',
            'alamat' => 'Jl. Melati Contoh No. 25',
            'no_telepon' => '080000000104',
            'dusun' => 'Dusun Contoh',
            'rt' => '003',
            'rw' => '002',
            'desa_kelurahan' => 'Kel. Contoh',
            'kecamatan' => 'Kec. Contoh',
            'status_perkawinan' => 'menikah',
            'pekerjaan' => 'Pensiunan',
            'status_peserta' => 'aktif',
            'created_by' => $penggunaKader2->id_pengguna,
        ]);

        $lansia2 = Peserta::create([
            'id_kategori_saat_ini' => 4,
            'sync_id' => '11111111-1111-4111-8111-000000000005',
            'nomor_identitas_peserta' => 'PM4-2026-0005',
            'nik' => '9999000000000005',
            'nama_lengkap' => '[DUMMY] Ibu Hartati',
            'jenis_kelamin' => 'P',
            'tempat_lahir' => 'Kota Contoh',
            'tanggal_lahir' => '1959-07-08',
            'alamat' => 'Jl. Melati Contoh No. 28',
            'no_telepon' => '080000000105',
            'dusun' => 'Dusun Contoh',
            'rt' => '003',
            'rw' => '002',
            'desa_kelurahan' => 'Kel. Contoh',
            'kecamatan' => 'Kec. Contoh',
            'status_perkawinan' => 'cerai_mati',
            'pekerjaan' => 'Ibu Rumah Tangga',
            'status_peserta' => 'aktif',
            'created_by' => $penggunaKader2->id_pengguna,
        ]);

        // Riwayat penyakit lansia
        RiwayatPenyakitPeserta::create([
            'id_peserta' => $lansia1->id_peserta, 'id_jenis_penyakit' => 1, 'sumber_riwayat' => 'pribadi',
            'keterangan' => '[DUMMY] Hipertensi terkontrol', 'tanggal_dicatat' => '2026-10-10', 'created_by' => $penggunaKader2->id_pengguna,
        ]);
        RiwayatPenyakitPeserta::create([
            'id_peserta' => $lansia1->id_peserta, 'id_jenis_penyakit' => 2, 'sumber_riwayat' => 'keluarga',
            'keterangan' => '[DUMMY] Riwayat keluarga DM', 'tanggal_dicatat' => '2026-10-10', 'created_by' => $penggunaKader2->id_pengguna,
        ]);

        // 2 episode kehamilan untuk Ibu Citra
        RiwayatKehamilan::create([
            'sync_id' => '22222222-2222-4222-8222-000000000001',
            'id_peserta' => $bumil->id_peserta, 'kehamilan_ke' => 1, 'gravida' => 1, 'partus' => 1, 'abortus' => 0,
            'hpht' => '2022-01-10', 'hpl' => '2022-10-17', 'tinggi_badan_awal_cm' => 155,
            'status_kehamilan' => 'melahirkan', 'tanggal_selesai' => '2022-10-12',
            'catatan_riwayat' => '[DUMMY] Persalinan normal anak pertama', 'created_by' => $penggunaKader1->id_pengguna,
        ]);
        $hamil2 = RiwayatKehamilan::create([
            'sync_id' => '22222222-2222-4222-8222-000000000002',
            'id_peserta' => $bumil->id_peserta, 'kehamilan_ke' => 2, 'gravida' => 2, 'partus' => 1, 'abortus' => 0,
            'hpht' => '2026-05-12', 'hpl' => '2027-02-16', 'tinggi_badan_awal_cm' => 155,
            'status_kehamilan' => 'berjalan', 'catatan_riwayat' => '[DUMMY] Kehamilan kedua dipantau rutin',
            'created_by' => $penggunaKader1->id_pengguna,
        ]);

        // 3 jadwal bulanan (Okt, Nov, Des 2026)
        $j1 = JadwalKegiatan::create([
            'sync_id' => '33333333-3333-4333-8333-000000000001',
            'tahun' => 2026, 'bulan' => 10, 'nama_acara' => '[DUMMY] Posyandu Melati IVA Oktober 2026',
            'tanggal_kegiatan' => '2026-10-13', 'waktu_mulai' => '08:00:00', 'waktu_selesai' => '11:30:00',
            'lokasi' => 'Balai Posyandu Contoh', 'status_pelaksanaan' => 'selesai', 'created_by' => $admin->id_pengguna,
        ]);
        $j2 = JadwalKegiatan::create([
            'sync_id' => '33333333-3333-4333-8333-000000000002',
            'tahun' => 2026, 'bulan' => 11, 'nama_acara' => '[DUMMY] Posyandu Melati IVA November 2026',
            'tanggal_kegiatan' => '2026-11-10', 'waktu_mulai' => '08:00:00', 'waktu_selesai' => '11:30:00',
            'lokasi' => 'Balai Posyandu Contoh', 'status_pelaksanaan' => 'selesai', 'created_by' => $admin->id_pengguna,
        ]);
        $j3 = JadwalKegiatan::create([
            'sync_id' => '33333333-3333-4333-8333-000000000003',
            'tahun' => 2026, 'bulan' => 12, 'nama_acara' => '[DUMMY] Posyandu Melati IVA Desember 2026',
            'tanggal_kegiatan' => '2026-12-15', 'waktu_mulai' => '08:00:00', 'waktu_selesai' => '11:30:00',
            'lokasi' => 'Balai Posyandu Contoh', 'status_pelaksanaan' => 'selesai', 'created_by' => $admin->id_pengguna,
        ]);

        foreach ([$j1, $j2, $j3] as $jadwal) {
            foreach ([1, 2, 3, 4, 5] as $idJenis) {
                DB::table('detail_kegiatan')->insert([
                    'id_jadwal' => $jadwal->id_jadwal,
                    'id_jenis_kegiatan' => $idJenis,
                    'status_terlaksana' => true,
                    'jumlah_sasaran' => 20,
                    'catatan_pelaksanaan' => '[DUMMY] Terlaksana',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            KehadiranKader::create(['sync_id' => (string) str()->uuid(), 'id_jadwal' => $jadwal->id_jadwal, 'id_kader' => $kader1->id_kader, 'status_hadir' => 'hadir', 'tugas_meja' => 'Langkah 1 & 2', 'created_by' => $admin->id_pengguna]);
            KehadiranKader::create(['sync_id' => (string) str()->uuid(), 'id_jadwal' => $jadwal->id_jadwal, 'id_kader' => $kader2->id_kader, 'status_hadir' => 'hadir', 'tugas_meja' => 'Langkah 3 & 4', 'created_by' => $admin->id_pengguna]);
        }

        // Tren kunjungan & pemeriksaan 3 bulan (Okt, Nov, Des 2026)
        $bulanData = [
            [$j1, '2026-10-13', 5, 6.9, 63.0, 41.5, 13.0, 25, 11.4, 86.2, 47.8, 15.2, 22, 57.5, 112, 74, 24.8, 61.8, 142, 88, 160],
            [$j2, '2026-11-10', 6, 7.3, 64.5, 42.1, 13.3, 26, 11.7, 87.0, 48.0, 15.4, 26, 58.6, 115, 76, 25.0, 61.5, 138, 86, 155],
            [$j3, '2026-12-15', 7, 7.7, 66.0, 42.8, 13.6, 27, 12.0, 87.9, 48.2, 15.6, 31, 59.8, 118, 76, 25.3, 61.2, 146, 90, 168],
        ];

        foreach ($bulanData as $idx => $row) {
            [$jdw, $tgl, $umBayi, $bbBayi, $pbBayi, $lkBayi, $lilaBayi, $umBal, $bbBal, $tbBal, $lkBal, $lilaBal, $usiaHam, $bbHam, $tdSHam, $tdDHam, $lilaHam, $bbLan, $tdSLan, $tdDLan, $gdLan] = $row;

            foreach ([$bayi, $balita, $bumil, $lansia1, $lansia2] as $pst) {
                KehadiranPeserta::create([
                    'sync_id' => (string) str()->uuid(),
                    'id_jadwal' => $jdw->id_jadwal,
                    'id_peserta' => $pst->id_peserta,
                    'status_hadir' => 'hadir',
                    'waktu_hadir' => "$tgl 08:30:00",
                    'tanda_tangan' => true,
                    'created_by' => $penggunaKader1->id_pengguna,
                ]);
            }

            $kBayi = Kunjungan::create(['sync_id' => (string) str()->uuid(), 'id_peserta' => $bayi->id_peserta, 'id_kategori_saat_kunjungan' => 1, 'id_jadwal' => $jdw->id_jadwal, 'id_kader_pencatat' => $kader1->id_kader, 'tanggal_kunjungan' => $tgl, 'umur_bulan_saat_kunjungan' => $umBayi, 'umur_tahun_saat_kunjungan' => 0, 'created_by' => $penggunaKader1->id_pengguna]);
            PemeriksaanBayiBalita::create(['sync_id' => (string) str()->uuid(), 'id_kunjungan' => $kBayi->id_kunjungan, 'berat_badan_kg' => $bbBayi, 'panjang_tinggi_badan_cm' => $pbBayi, 'cara_ukur_tb' => 'telentang', 'lingkar_kepala_cm' => $lkBayi, 'lila_cm' => $lilaBayi, 'status_pertumbuhan_bb' => 'naik', 'status_bb_u' => 'gizi_baik', 'status_pb_tb_u' => 'normal', 'status_bb_pb_tb' => 'gizi_baik', 'status_lingkar_kepala' => 'normal', 'status_lila' => 'hijau', 'hasil_perkembangan' => 'lengkap', 'asi_eksklusif' => $umBayi <= 6 ? 'ya' : 'tidak', 'mp_asi_sesuai' => $umBayi > 6 ? 'ya' : null, 'tbc_batuk_terus_menerus' => false, 'tbc_demam_2_minggu' => false, 'tbc_bb_tidak_naik_turun' => false, 'tbc_kontak_erat' => false, 'indikasi_rujuk_tbc' => false, 'created_by' => $penggunaKader1->id_pengguna]);

            $kBal = Kunjungan::create(['sync_id' => (string) str()->uuid(), 'id_peserta' => $balita->id_peserta, 'id_kategori_saat_kunjungan' => 2, 'id_jadwal' => $jdw->id_jadwal, 'id_kader_pencatat' => $kader1->id_kader, 'tanggal_kunjungan' => $tgl, 'umur_bulan_saat_kunjungan' => $umBal, 'umur_tahun_saat_kunjungan' => 2, 'created_by' => $penggunaKader1->id_pengguna]);
            PemeriksaanBayiBalita::create(['sync_id' => (string) str()->uuid(), 'id_kunjungan' => $kBal->id_kunjungan, 'berat_badan_kg' => $bbBal, 'panjang_tinggi_badan_cm' => $tbBal, 'cara_ukur_tb' => 'berdiri', 'lingkar_kepala_cm' => $lkBal, 'lila_cm' => $lilaBal, 'status_pertumbuhan_bb' => 'naik', 'status_bb_u' => 'gizi_baik', 'status_pb_tb_u' => 'normal', 'status_bb_pb_tb' => 'gizi_baik', 'status_lingkar_kepala' => 'normal', 'status_lila' => 'hijau', 'hasil_perkembangan' => 'lengkap', 'mp_asi_sesuai' => 'ya', 'patuh_mt_pangan_lokal' => 'ya', 'tbc_batuk_terus_menerus' => false, 'tbc_demam_2_minggu' => false, 'tbc_bb_tidak_naik_turun' => false, 'tbc_kontak_erat' => false, 'indikasi_rujuk_tbc' => false, 'created_by' => $penggunaKader1->id_pengguna]);

            $kHam = Kunjungan::create(['sync_id' => (string) str()->uuid(), 'id_peserta' => $bumil->id_peserta, 'id_kategori_saat_kunjungan' => 3, 'id_jadwal' => $jdw->id_jadwal, 'id_kader_pencatat' => $kader1->id_kader, 'tanggal_kunjungan' => $tgl, 'umur_tahun_saat_kunjungan' => 30, 'created_by' => $penggunaKader1->id_pengguna]);
            PemeriksaanIbuHamil::create(['sync_id' => (string) str()->uuid(), 'id_kunjungan' => $kHam->id_kunjungan, 'id_kehamilan' => $hamil2->id_kehamilan, 'usia_kehamilan_minggu' => $usiaHam, 'berat_badan_kg' => $bbHam, 'tinggi_badan_cm' => 155, 'tekanan_darah_sistolik' => $tdSHam, 'tekanan_darah_diastolik' => $tdDHam, 'lila_cm' => $lilaHam, 'hasil_pemeriksaan_kehamilan' => '[DUMMY] Kondisi umum baik', 'konsumsi_ttd' => 'ya', 'jumlah_ttd_diberikan' => 30, 'status_risiko_kehamilan' => 'normal', 'created_by' => $penggunaKader1->id_pengguna]);

            $kLan = Kunjungan::create(['sync_id' => (string) str()->uuid(), 'id_peserta' => $lansia1->id_peserta, 'id_kategori_saat_kunjungan' => 4, 'id_jadwal' => $jdw->id_jadwal, 'id_kader_pencatat' => $kader2->id_kader, 'tanggal_kunjungan' => $tgl, 'umur_tahun_saat_kunjungan' => 65, 'keluhan_umum' => $idx === 2 ? '[DUMMY] Sesak saat menanjak' : null, 'created_by' => $penggunaKader2->id_pengguna]);
            $imt = round($bbLan / (1.6 * 1.6), 2);
            PemeriksaanLansia::create(['sync_id' => (string) str()->uuid(), 'id_kunjungan' => $kLan->id_kunjungan, 'berat_badan_kg' => $bbLan, 'tinggi_badan_cm' => 160, 'imt' => $imt, 'status_imt' => 'normal', 'lingkar_perut_cm' => 88, 'lila_cm' => 28, 'tekanan_darah_sistolik' => $tdSLan, 'tekanan_darah_diastolik' => $tdDLan, 'status_tekanan_darah' => 'risiko', 'kadar_gula_darah_mg_dl' => $gdLan, 'status_gula_darah' => 'risiko', 'tbc_batuk_terus_menerus' => false, 'tbc_demam_2_minggu' => false, 'tbc_bb_tetap_turun' => false, 'tbc_kontak_erat' => false, 'status_skrining_tbc' => 'normal', 'risiko_merokok' => true, 'risiko_tinggi_gula' => false, 'risiko_tinggi_garam' => true, 'risiko_tinggi_lemak' => false, 'status_risiko' => 'sedang', 'catatan_risiko' => '[DUMMY] Pemantauan TD & gula darah rutin', 'created_by' => $penggunaKader2->id_pengguna]);

            if ($idx === 0) {
                RiwayatImunisasi::create(['sync_id' => (string) str()->uuid(), 'id_kunjungan' => $kBayi->id_kunjungan, 'id_jenis_imunisasi' => 8, 'tanggal_imunisasi' => $tgl, 'status_kelengkapan' => 'diberikan', 'nama_petugas' => '[DUMMY] Nakes Puskesmas', 'created_by' => $penggunaKader1->id_pengguna]);
                RiwayatImunisasi::create(['sync_id' => (string) str()->uuid(), 'id_kunjungan' => $kBayi->id_kunjungan, 'id_jenis_imunisasi' => 10, 'tanggal_imunisasi' => $tgl, 'status_kelengkapan' => 'diberikan', 'nama_petugas' => '[DUMMY] Nakes Puskesmas', 'created_by' => $penggunaKader1->id_pengguna]);
                PemberianVitamin::create(['sync_id' => (string) str()->uuid(), 'id_kunjungan' => $kBal->id_kunjungan, 'jenis_vitamin' => 'vitamin_a_merah', 'dosis' => '200.000 IU', 'tanggal_pemberian' => $tgl, 'created_by' => $penggunaKader1->id_pengguna]);
            }

            if ($idx === 2) {
                PemeriksaanIndera::create(['sync_id' => (string) str()->uuid(), 'id_kunjungan' => $kLan->id_kunjungan, 'penglihatan_mata_kanan' => 'gangguan', 'penglihatan_mata_kiri' => 'normal', 'pendengaran_telinga_kanan' => 'normal', 'pendengaran_telinga_kiri' => 'gangguan', 'catatan_indera' => '[DUMMY] Evaluasi lanjutan mata kanan & telinga kiri', 'created_by' => $penggunaKader2->id_pengguna]);
                SkriningPpokPuma::create(['sync_id' => (string) str()->uuid(), 'id_kunjungan' => $kLan->id_kunjungan, 'jenis_kelamin_saat_skrining' => 'L', 'skor_jenis_kelamin' => 1, 'usia_saat_skrining' => 65, 'skor_usia' => 2, 'riwayat_merokok' => 'lebih_30_bks_th', 'jumlah_rokok_per_hari' => 20, 'skor_merokok' => 2, 'napas_pendek_jalan_cepat' => true, 'dahak_tanpa_flu' => true, 'batuk_tanpa_flu' => true, 'pernah_spirometri_peakflow' => false, 'riwayat_penyakit_terkait' => '[DUMMY] Hipertensi', 'total_skor_puma' => 8, 'kategori_risiko_puma' => 'tinggi', 'catatan' => '[DUMMY] Disarankan evaluasi lanjut di Puskesmas', 'created_by' => $penggunaKader2->id_pengguna]);
                Rujukan::create(['sync_id' => (string) str()->uuid(), 'id_kunjungan' => $kLan->id_kunjungan, 'sumber_rujukan' => 'ppok_puma', 'fasilitas_tujuan' => 'puskesmas', 'nama_fasilitas' => '[DUMMY] Puskesmas Contoh', 'alasan_rujukan' => '[DUMMY] Skor skrining PUMA tinggi (8) & TD tinggi', 'tanggal_rujukan' => $tgl, 'status_tindak_lanjut' => 'dirujuk', 'created_by' => $penggunaKader2->id_pengguna]);
            }

            PemberianPmt::create(['sync_id' => (string) str()->uuid(), 'id_kunjungan' => $kBal->id_kunjungan, 'id_jadwal' => $jdw->id_jadwal, 'jenis_pmt' => 'penyuluhan', 'nama_menu_pmt' => '[DUMMY] Bubur Kacang Hijau', 'jumlah_porsi' => 1, 'patuh_konsumsi' => 'ya', 'tanggal_pemberian' => $tgl, 'created_by' => $penggunaKader1->id_pengguna]);
            Penyuluhan::create(['sync_id' => (string) str()->uuid(), 'id_kunjungan' => null, 'id_jadwal' => $jdw->id_jadwal, 'id_kader_pemberi' => $kader1->id_kader, 'topik_penyuluhan' => '[DUMMY] Gizi Seimbang & Pencegahan Stunting', 'ringkasan_materi' => '[DUMMY] Edukasi kelompok di Langkah 5', 'tanggal_penyuluhan' => $tgl, 'created_by' => $penggunaKader1->id_pengguna]);

            // Kunjungan lansia 2
            $kLan2 = Kunjungan::create(['sync_id' => (string) str()->uuid(), 'id_peserta' => $lansia2->id_peserta, 'id_kategori_saat_kunjungan' => 4, 'id_jadwal' => $jdw->id_jadwal, 'id_kader_pencatat' => $kader2->id_kader, 'tanggal_kunjungan' => $tgl, 'umur_tahun_saat_kunjungan' => 67, 'created_by' => $penggunaKader2->id_pengguna]);
            PemeriksaanLansia::create(['sync_id' => (string) str()->uuid(), 'id_kunjungan' => $kLan2->id_kunjungan, 'berat_badan_kg' => 54.0, 'tinggi_badan_cm' => 152, 'imt' => 23.37, 'status_imt' => 'normal', 'lingkar_perut_cm' => 81, 'lila_cm' => 26, 'tekanan_darah_sistolik' => 122, 'tekanan_darah_diastolik' => 78, 'status_tekanan_darah' => 'normal', 'kadar_gula_darah_mg_dl' => 108, 'status_gula_darah' => 'normal', 'tbc_batuk_terus_menerus' => false, 'tbc_demam_2_minggu' => false, 'tbc_bb_tetap_turun' => false, 'tbc_kontak_erat' => false, 'status_skrining_tbc' => 'normal', 'risiko_merokok' => false, 'risiko_tinggi_gula' => false, 'risiko_tinggi_garam' => false, 'risiko_tinggi_lemak' => false, 'status_risiko' => 'rendah', 'created_by' => $penggunaKader2->id_pengguna]);
        }
    }
}
