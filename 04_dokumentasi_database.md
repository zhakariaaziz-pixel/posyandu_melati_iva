# Dokumentasi Database Designer — Posyandu Melati IVA

Dokumentasi ini disusun untuk laporan kelompok, presentasi, panduan instalasi XAMPP/phpMyAdmin, dan acuan integrasi aplikasi web **Posyandu Melati IVA**.

---

## 1. Tujuan Database
Membangun database relasional MySQL (`posyandu_melati_iva`) yang:
- Menyimpan seluruh data identitas peserta, kunjungan, pemeriksaan kesehatan, imunisasi, vitamin A, PMT, penyuluhan, rujukan, jadwal kegiatan, dan kehadiran secara terstruktur.
- Mempertahankan seluruh riwayat pemeriksaan dari bulan ke bulan tanpa menimpa data lama.
- Aman, mendukung *soft delete*, jejak audit (`audit_log`), dan siap dipakai pada mode **online maupun offline sementara**.
- Bebas dari kategori yang tidak diminta (**tidak ada** kategori *ibu menyusui* dan *anak usia sekolah/remaja*).

---

## 2. Analisis Kebutuhan (Berdasarkan 11 Foto Formulir Asli)

| Sumber Formulir | Cakupan Data Utama |
| :--- | :--- |
| **Kartu Bantu Bayi, Balita & Apras (Langkah 1–5, 26 kolom)** | Identitas + BB/PB lahir + nama ayah/ibu; BB, PB/TB, LK, LiLA (Hijau/Merah); plotting BB/U, PB/TB/U, BB/PB atau BB/TB, IMT 5–6 thn, lingkar kepala; checklist perkembangan (lengkap/tidak); skrining TBC 4 gejala (**rujuk jika ≥2 Ya**); ASI eksklusif, MP-ASI, imunisasi, Vitamin A, obat cacing, kepatuhan MT pangan lokal, edukasi, gejala sakit, rujukan. |
| **Kartu Bantu Dewasa Lansia (18–59 Tahun)** | Identitas + status perkawinan, pekerjaan, riwayat penyakit pribadi & keluarga (Hipertensi, DM, Stroke, Jantung, Asma), perilaku berisiko (merokok, gula, garam, lemak).<br>**A. Rutin Bulanan:** BB, TB, IMT + plotting, lingkar perut, LiLA, TD + plotting, gula darah (nakes) + plotting, skrining TBC 4 gejala (**risiko jika ≥1 Ya**), penggunaan alat kontrasepsi *(dipisah dari blok TBC)*, penyuluhan, rujukan.<br>**B. 6 Bulanan:** tes penglihatan *hitung jari* (kanan/kiri), tes pendengaran *berbisik* (kanan/kiri), penyuluhan, rujukan.<br>**C. Tahunan (PPOK PUMA ≥40 thn):** JK, usia, merokok, 4 pertanyaan pernapasan/spirometri, skor PUMA, rujukan. |
| **Pemeriksaan Ibu Hamil** *(berdasarkan prompt — foto kartu ibu hamil belum terlampir)* | Episode kehamilan (`riwayat_kehamilan`: HPHT, HPL, GPA opsional) dan pemeriksaan per tanggal (usia kehamilan, BB, TB, TD, LiLA, keluhan, TTD, status risiko, penyuluhan, rujukan). |
| **Papan Jadwal Rencana Kegiatan Kader** | 9 jenis kegiatan resmi: Penimbangan, Pemberian PMT, Penyuluhan, Imunisasi, Pemeriksaan Bumil, Arisan, Kunjungan Rumah, Rapat Rutin, Pelacakan Gizi Kurang. |
| **Buku Daftar Hadir & Buku Daftar Kader** | Daftar hadir peserta (dengan ringkasan BB/PB/LK/LiLA melalui view), daftar hadir kader & penugasan meja. |

> **Catatan privasi:** Data warga dan kader asli yang tampak pada foto **tidak dimasukkan** ke file dummy maupun dokumentasi ini. Seluruh contoh pada `02_data_dummy.sql` adalah data fiktif bertanda `[DUMMY]`.

---

## 3. Daftar 26 Tabel & Fungsinya

| Kelompok | Nama Tabel | Primary Key | Foreign Key Utama | Fungsi |
| :--- | :--- | :--- | :--- | :--- |
| **Master & Ref** | `pengguna` | `id_pengguna` | — | Akun login Admin & Kader |
| | `kader` | `id_kader` | `id_pengguna` (UNIQUE, NULL) | Profil kader Posyandu |
| | `kategori_peserta` | `id_kategori` | — | 5 kategori: Bayi, Balita, Ibu Hamil, Dewasa, Lansia |
| | `jenis_imunisasi` | `id_jenis_imunisasi` | — | Daftar baku vaksin/imunisasi |
| | `jenis_penyakit` | `id_jenis_penyakit` | — | Daftar baku penyakit pribadi/keluarga |
| | `jenis_kegiatan` | `id_jenis_kegiatan` | — | Daftar 9 kegiatan Posyandu |
| **Peserta** | `peserta` | `id_peserta` | `id_kategori_saat_ini`, `created_by`, `updated_by` | Master identitas peserta (NIK boleh `NULL`, tetap `UNIQUE`) |
| | `riwayat_penyakit_peserta` | `id_riwayat_penyakit` | `id_peserta`, `id_jenis_penyakit` | Normalisasi checkbox riwayat pribadi & keluarga |
| | `riwayat_kehamilan` | `id_kehamilan` | `id_peserta` | Episode kehamilan (1 ibu bisa >1 kehamilan) |
| **Kegiatan** | `jadwal_kegiatan` | `id_jadwal` | `created_by`, `updated_by` | Jadwal kegiatan bulanan Posyandu |
| | `detail_kegiatan` | `id_detail_kegiatan` | `id_jadwal`, `id_jenis_kegiatan` | Relasi M:N jadwal ↔ jenis kegiatan |
| | `kehadiran_peserta` | `id_kehadiran_peserta` | `id_jadwal`, `id_peserta` | Relasi M:N daftar hadir peserta |
| | `kehadiran_kader` | `id_kehadiran_kader` | `id_jadwal`, `id_kader` | Relasi M:N daftar hadir kader |
| **Kunjungan & Pemeriksaan** | `kunjungan` | `id_kunjungan` | `id_peserta`, `id_kategori_saat_kunjungan`, `id_jadwal`, `id_kader_pencatat` | Transaksi induk tiap kedatangan peserta |
| | `pemeriksaan_bayi_balita` | `id_pemeriksaan_balita` | `id_kunjungan` (UNIQUE) | Formulir pemeriksaan bayi & balita |
| | `pemeriksaan_ibu_hamil` | `id_pemeriksaan_bumil` | `id_kunjungan` (UNIQUE), `id_kehamilan` | Formulir pemeriksaan ibu hamil |
| | `pemeriksaan_dewasa_lansia` | `id_pemeriksaan_dl` | `id_kunjungan` (UNIQUE) | Bagian A rutin bulanan dewasa & lansia |
| | `pemeriksaan_indera` | `id_pemeriksaan_indera` | `id_kunjungan` (UNIQUE) | Bagian B 6 bulanan (penglihatan & pendengaran) |
| | `skrining_ppok_puma` | `id_skrining_puma` | `id_kunjungan` (UNIQUE) | Bagian C tahunan PPOK PUMA (usia ≥40 thn) |
| **Layanan Tambahan** | `riwayat_imunisasi` | `id_riwayat_imunisasi` | `id_kunjungan`, `id_jenis_imunisasi` | Catatan imunisasi (1 kunjungan bisa >1 vaksin) |
| | `pemberian_vitamin` | `id_pemberian_vitamin` | `id_kunjungan` | Catatan Vitamin A |
| | `pemberian_pmt` | `id_pemberian_pmt` | `id_kunjungan`, `id_jadwal` | Catatan pemberian PMT |
| | `penyuluhan` | `id_penyuluhan` | `id_kunjungan`, `id_jadwal`, `id_kader_pemberi` | Catatan edukasi individu/kelompok |
| | `rujukan` | `id_rujukan` | `id_kunjungan` | Rujukan terpusat Pustu/Puskesmas/RS |
| **Keamanan & Sync** | `audit_log` | `id_log` | `id_pengguna` | Log perubahan data penting & login |
| | `sinkronisasi_data` | `id_sinkronisasi` | `id_pengguna` | Antrean, status & konflik sync offline |

### SQL Views Tambahan (Bebas Duplikasi)
- `v_pemeriksaan_dewasa` — menyaring pemeriksaan rutin bulanan khusus kategori **Dewasa**.
- `v_pemeriksaan_lansia` — menyaring pemeriksaan rutin bulanan khusus kategori **Lansia**.
- `v_daftar_hadir_balita` — menyusun kolom `Nama Balita`, `BB`, `PB`, `LK`, `LiLA`, `Ttd`, `Keterangan` sesuai buku daftar hadir.
- `v_rekap_peserta_per_kategori` — hitung peserta aktif per kategori.
- `v_riwayat_kunjungan_lengkap` — ringkasan kunjungan + kategori saat kunjungan + kader + jumlah rujukan.

---

## 4. Ringkasan Relasi Antartabel & Alur Penyimpanan Data

- **1 : 0..1** — `pengguna` → `kader`; `kunjungan` → masing-masing tabel pemeriksaan (`pemeriksaan_bayi_balita`, `pemeriksaan_ibu_hamil`, `pemeriksaan_dewasa_lansia`, `pemeriksaan_indera`, `skrining_ppok_puma`).
- **1 : N** — `peserta` → `kunjungan`, `riwayat_kehamilan`; `riwayat_kehamilan` → `pemeriksaan_ibu_hamil`; `kunjungan` → `riwayat_imunisasi`, `pemberian_vitamin`, `pemberian_pmt`, `penyuluhan`, `rujukan`.
- **M : N (via tabel penghubung)** — `jadwal_kegiatan` ↔ `jenis_kegiatan` (`detail_kegiatan`), `jadwal_kegiatan` ↔ `peserta` (`kehadiran_peserta`), `jadwal_kegiatan` ↔ `kader` (`kehadiran_kader`), `peserta` ↔ `jenis_penyakit` (`riwayat_penyakit_peserta`), `kunjungan` ↔ `jenis_imunisasi` (`riwayat_imunisasi`).

**Alur data saat pelayanan:**
1. Kader login lewat `pengguna`.
2. Jika peserta baru, simpan ke `peserta` (NIK boleh kosong).
3. Saat hari buka Posyandu, buat/pilih `jadwal_kegiatan` → catat `kehadiran_kader` & `kehadiran_peserta`.
4. Buka baris baru di `kunjungan` (merekam tanggal & kategori peserta saat itu).
5. Isi hasil pemeriksaan pada tabel pemeriksaan yang sesuai (data bulan lalu tidak pernah tertimpa).
6. Bila ada imunisasi/Vitamin A/PMT/penyuluhan/rujukan, simpan ke tabel layanan masing-masing.
7. Catat perubahan penting ke `audit_log`.

---

## 5. Normalisasi (3NF)
- **1NF:** Tidak ada kolom bernilai ganda. Contoh: tekanan darah dipisah menjadi `sistolik` & `diastolik`; RT/RW dipisah; imunisasi, riwayat penyakit, dan kunjungan per bulan menjadi baris/tabel terpisah.
- **2NF:** Semua tabel memakai PK tunggal `AUTO_INCREMENT` sehingga tidak ada ketergantungan parsial. Identitas peserta tidak diulang di tabel pemeriksaan atau daftar hadir.
- **3NF:** Nama kategori, imunisasi, penyakit, dan kegiatan diletakkan di tabel referensi. Umur sekarang tidak disimpan statis di `peserta` (dihitung dari `tanggal_lahir`), sedangkan `umur_bulan_saat_kunjungan`/`umur_tahun_saat_kunjungan` & `skor_*` disimpan sebagai **snapshot medis historis**.

---

## 6. ERD Lengkap (Mermaid)

```mermaid
erDiagram
    pengguna ||--o| kader : memiliki_profil
    pengguna ||--o{ audit_log : mencatat
    pengguna ||--o{ sinkronisasi_data : menyinkronkan
    kategori_peserta ||--o{ peserta : kategori_aktif
    kategori_peserta ||--o{ kunjungan : kategori_saat_periksa
    peserta ||--o{ riwayat_penyakit_peserta : memiliki
    jenis_penyakit ||--o{ riwayat_penyakit_peserta : dirujuk_oleh
    peserta ||--o{ riwayat_kehamilan : memiliki_episode
    peserta ||--o{ kunjungan : melakukan
    peserta ||--o{ kehadiran_peserta : hadir_di
    jadwal_kegiatan ||--o{ detail_kegiatan : mencakup
    jenis_kegiatan ||--o{ detail_kegiatan : dijadwalkan_pada
    jadwal_kegiatan ||--o{ kehadiran_peserta : mencatat_peserta
    jadwal_kegiatan ||--o{ kehadiran_kader : mencatat_kader
    kader ||--o{ kehadiran_kader : bertugas_di
    jadwal_kegiatan ||--o{ kunjungan : menaungi
    kader ||--o{ kunjungan : mencatat_layanan
    kader ||--o{ penyuluhan : memberikan
    kunjungan ||--o| pemeriksaan_bayi_balita : hasil_balita
    kunjungan ||--o| pemeriksaan_ibu_hamil : hasil_bumil
    riwayat_kehamilan ||--o{ pemeriksaan_ibu_hamil : catatan_hamil
    kunjungan ||--o| pemeriksaan_dewasa_lansia : hasil_bulanan
    kunjungan ||--o| pemeriksaan_indera : hasil_6_bulanan
    kunjungan ||--o| skrining_ppok_puma : hasil_tahunan
    kunjungan ||--o{ riwayat_imunisasi : menerima
    jenis_imunisasi ||--o{ riwayat_imunisasi : jenis_vaksin
    kunjungan ||--o{ pemberian_vitamin : menerima
    kunjungan ||--o{ pemberian_pmt : menerima
    jadwal_kegiatan ||--o{ pemberian_pmt : menyediakan
    kunjungan ||--o{ penyuluhan : menerima
    jadwal_kegiatan ||--o{ penyuluhan : menyelenggarakan
    kunjungan ||--o{ rujukan : menghasilkan
```

*(Diagram atribut penuh per kolom tersedia di tahapan desain percakapan dan terimplementasi langsung pada `01_posyandu_melati_iva.sql`.)*

---

## 7. Keamanan Database
1. **Password hashing:** Gunakan `password_hash($password, PASSWORD_BCRYPT)` atau `PASSWORD_ARGON2ID` (PHP) dan verifikasi via `password_verify()`. Dilarang menyimpan teks biasa.
2. **Hak akses aplikasi:**
   - `admin`: kelola akun `pengguna` & `kader`, lihat `audit_log` & `sinkronisasi_data`, akses penuh data Posyandu.
   - `kader`: lihat & kelola seluruh data layanan peserta/kegiatan Posyandu (tanpa batas kepemilikan per kader), **tidak** bisa mengelola akun admin/kader lain.
3. **Hak akses MySQL:** Buat user database khusus aplikasi (hanya `SELECT, INSERT, UPDATE, DELETE` pada `posyandu_melati_iva.*`), jangan memakai `root` tanpa password saat aplikasi dipakai nyata.
4. **Integritas data:** Foreign key `ON DELETE RESTRICT` mencegah penghapusan peserta/kunjungan yang sudah punya riwayat medis; `UNIQUE` mencegah duplikasi NIK dan `sync_id`.
5. **Soft delete:** Penonaktifan peserta/kader/pengguna memakai `deleted_at` & `status_peserta = 'nonaktif'` agar histori tetap utuh.
6. **Audit log:** Setiap `INSERT`, `UPDATE`, `SOFT_DELETE`, `LOGIN`, dan `LOGOUT` direkam ke `audit_log` dengan format JSON di `data_lama` dan `data_baru`.
7. **Perlindungan data pribadi:** Masking tampilan NIK di tabel daftar umum (mis. tampilkan 4 digit akhir) dan gunakan `prepared statements` (PDO/MySQLi) agar kebal terhadap SQL Injection.

---

## 8. Mekanisme Online & Offline Sementara

### Perbandingan 2 Skenario
| Skenario | Kondisi | Arsitektur yang Bekerja |
| :--- | :--- | :--- |
| **1. Internet mati, LAN lokal aktif** | Wi-Fi Posyandu tidak punya internet, tetapi HP/laptop kader terhubung ke router lokal yang sama dengan PC server XAMPP. | Aplikasi langsung terhubung ke API lokal & MySQL XAMPP secara *real-time*. Semua kader langsung melihat data terbaru tanpa antrean offline. |
| **2. Terputus total dari server lokal** | Kader melakukan kunjungan rumah/sweeping di luar jangkauan Wi-Fi atau PC XAMPP sementara mati. | **PWA + Service Worker** menampilkan antarmuka, lalu data disimpan ke **IndexedDB** dengan `sync_id` (UUID v4) dan `status_sinkronisasi = 'pending'`. Saat kembali online/terhubung ke LAN, API mengirim antrean ke MySQL. |

### Pencegahan Duplikasi & Penanganan Konflik
- **Idempotency via `sync_id`:** Sebelum `INSERT`, API mengecek apakah `sync_id` sudah ada di tabel target. Jika sudah ada, server mengembalikan ID yang sudah tersimpan (bukan membuat baris ganda).
- **Resolusi konflik:** Bandingkan `updated_at` dari client dan server. Jika data server lebih baru daripada versi dasar client, tandai entri di `sinkronisasi_data` sebagai `conflict` dan tampilkan ke Admin agar tidak menimpa data medis diam-diam.

---

## 9. Cara Menjalankan di XAMPP & Mengimpor SQL di phpMyAdmin

1. Buka **XAMPP Control Panel**, lalu klik **Start** pada **Apache** dan **MySQL**.
2. Buka browser ke `http://localhost/phpmyadmin`.
3. Pilih tab **Import** (tidak perlu membuat database manual karena file `01` sudah memuat `CREATE DATABASE IF NOT EXISTS posyandu_melati_iva`).
4. Unggah dan jalankan secara **berurutan**:
   1. `01_posyandu_melati_iva.sql` *(membuat database, 26 tabel, 5 view, & data referensi awal)*
   2. `02_data_dummy.sql` *(memasukkan data pengujian fiktif)*
   3. `03_pengujian_database.sql` *(menjalankan query pengujian struktur, relasi, dan rekap)*
5. Pastikan muncul 26 tabel dan 5 view di panel kiri phpMyAdmin pada database `posyandu_melati_iva`.

---

## 10. Backup & Restore Database

### Backup via phpMyAdmin
1. Pilih database `posyandu_melati_iva` → tab **Export**.
2. Pilih metode **Quick** (atau **Custom** → centang *Add DROP TABLE / VIEW*), format **SQL** → klik **Go/Export**.
3. Simpan file dengan format nama tanggal, contoh: `backup_posyandu_melati_iva_2026-06-10.sql` di minimal 2 lokasi (flashdisk + cloud terenkripsi).

### Backup via Command Line XAMPP (`mysqldump`)
```bat
C:\xampp\mysql\bin\mysqldump.exe -u root posyandu_melati_iva > D:\backup\posyandu_melati_iva_2026-06-10.sql
```

### Restore via phpMyAdmin
1. Buat/pilih database `posyandu_melati_iva` → tab **Import**.
2. Pilih file backup `.sql` → klik **Go/Import**.

---

## 11. Panduan Integrasi Aplikasi Web (Tahap 10)

### A. Rekomendasi Koneksi & Pola Query Backend (Contoh PHP PDO)
```php
<?php
$pdo = new PDO(
    'mysql:host=127.0.0.1;dbname=posyandu_melati_iva;charset=utf8mb4',
    'user_posyandu',
    'password_kuat',
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]
);
```

### B. Rekomendasi Endpoint API Inti
| Modul | Endpoint Contoh | Catatan Database |
| :--- | :--- | :--- |
| Auth | `POST /api/login`, `POST /api/logout` | Verifikasi `pengguna.password_hash`, catat `audit_log` |
| Akun Kader (Admin) | `GET/POST/PUT /api/kader` | Khusus peran `admin` |
| Peserta | `GET/POST/PUT /api/peserta`, `PATCH /api/peserta/{id}/nonaktif` | Cek duplikasi `nik` jika tidak kosong; gunakan soft delete |
| Jadwal & Hadir | `GET/POST /api/jadwal`, `POST /api/kehadiran-peserta`, `POST /api/kehadiran-kader` | Gunakan `detail_kegiatan` untuk 9 kegiatan |
| Kunjungan & Pemeriksaan | `POST /api/kunjungan`, `POST /api/pemeriksaan/{jenis}` | Bungkus dalam `TRANSACTION` agar `kunjungan` + pemeriksaan + `audit_log` konsisten |
| Sinkronisasi Offline | `POST /api/sync/push`, `GET /api/sync/pull?since=...` | Wajib kirim `sync_id` (UUID v4) & log ke `sinkronisasi_data` |
| Laporan & Grafik | `GET /api/laporan/bulanan`, `GET /api/peserta/{id}/tren` | Manfaatkan view `v_pemeriksaan_dewasa`, `v_pemeriksaan_lansia`, `v_rekap_peserta_per_kategori` |

### C. Aturan Validasi Penting di Aplikasi Web
1. **Perhitungan otomatis sebelum simpan:**
   - `imt` = $\text{BB} / (\text{TB}/100)^2$; `status_imt`: Normal `18.5–24.9`, Risiko `<18.5` atau `>25`.
   - `status_tekanan_darah`: Normal `<130/85`, Risiko `≥130/85`.
   - **Skrining TBC berbeda per kelompok:** Bayi/Balita → `indikasi_rujuk_tbc = 1` jika **≥2 gejala Ya**; Dewasa/Lansia → `status_skrining_tbc = 'risiko'` jika **≥1 gejala Ya**.
   - `skrining_ppok_puma`: hanya dibuka untuk peserta usia **≥40 tahun**; hitung `total_skor_puma` dari skor JK + usia + merokok + gejala.
2. **Jangan pernah mengunci data `peserta` berdasarkan kader login** — semua kader bisa melihat dan memperbarui seluruh data Posyandu sesuai kebutuhan bisnis.
3. **Konfirmasi lanjutan sebelum produksi:** apabila nanti kelompok memperoleh **foto Kartu Ibu Hamil** atau **Kartu Khusus Lansia ≥60 tahun**, periksa apakah perlu kolom tambahan (mis. TFU, DJJ, Hb, atau SKILAS/AKS) lewat perintah `ALTER TABLE` yang aman.
