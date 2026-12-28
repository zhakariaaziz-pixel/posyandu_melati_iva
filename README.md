# PELITA — Pelayanan Terpadu Posyandu Melati IV A

Aplikasi web **PELITA (Pelayanan Terpadu Posyandu Melati IV A)** dibangun menggunakan **Laravel 12**, **PHP 8.2**, **MySQL / MariaDB (XAMPP)**, **Tailwind CSS (lokal/offline)**, **Chart.js (lokal/offline)**, **DomPDF**, dan dukungan **mode offline sementara berbasis PWA (Service Worker + IndexedDB)**.

---

## 1. Deskripsi Proyek
Sistem ini membantu kader dan admin **satu Posyandu** dalam:
- Mengelola data identitas peserta (NIK bersifat opsional, menggunakan ID internal unik `id_peserta` dan kode `PM4-YYYY-XXXX`).
- Menyimpan riwayat kunjungan dan pemeriksaan secara permanen per tanggal tanpa menimpa data lama.
- Mengelola pelayanan: Imunisasi, Vitamin A, PMT, Penyuluhan, dan Rujukan.
- Mengelola jadwal kegiatan bulanan, daftar hadir peserta, dan daftar hadir kader.
- Menyajikan dashboard statistik, grafik perkembangan, laporan bulanan, serta ekspor **PDF** dan **Excel (CSV UTF-8)**.
- Mencatat aktivitas penting ke `audit_log` dan mendukung input sementara saat perangkat terputus dari server lokal (PWA).

### Cakupan Kategori Peserta (4 Kategori)
1. **Bayi** (`BAYI`, 0–11 bulan)
2. **Balita** (`BALITA`, 12–59 bulan)
3. **Ibu Hamil** (`BUMIL`)
4. **Lansia** (`LANSIA`, 60+ tahun)

*(Tidak dibuat kategori pemeriksaan tersendiri untuk ibu menyusui, anak usia sekolah, remaja, maupun dewasa.)*

> **Catatan medis penting:** Seluruh hasil skrining (TBC, tekanan darah, gula darah, IMT, dan PPOK PUMA) berfungsi sebagai pemantauan awal, **bukan diagnosis medis otomatis**.

---

## 2. Persyaratan Sistem
- **XAMPP** (Apache + MySQL/MariaDB 10.4+)
- **PHP 8.2+** (ekstensi `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`, `xml`, `bcmath`, `iconv`, `json`, `tokenizer`, `ctype`; `zip` hanya diperlukan saat menjalankan Composer via flag `-d extension=zip` atau mengaktifkan di `php.ini`).
- Browser modern (Chrome / Edge / Firefox) untuk dukungan penuh PWA & IndexedDB.

*(Aset CSS `public/css/app.css` dan `public/js/chart.umd.min.js` sudah dibundel lokal sehingga aplikasi **tidak membutuhkan Node.js atau internet/CDN** untuk berjalan.)*

---

## 3. Struktur Folder Utama
```text
Posyandu/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php          # Login, logout, profil
│   │   │   ├── DashboardController.php     # KPI, statistik, grafik
│   │   │   ├── PesertaController.php       # CRUD peserta, soft delete, riwayat kehamilan
│   │   │   ├── PemeriksaanController.php   # Kunjungan & pemeriksaan 4 kategori
│   │   │   ├── PelayananController.php     # Imunisasi, Vitamin A, PMT, Penyuluhan, Rujukan
│   │   │   ├── KegiatanController.php      # Jadwal & daftar hadir peserta/kader
│   │   │   ├── LaporanController.php       # Laporan & ekspor PDF / Excel (CSV)
│   │   │   ├── PenggunaController.php      # Khusus Admin: akun, audit log, sync log
│   │   │   └── SyncController.php          # API offline sync (master, push, status)
│   │   └── Middleware/
│   │       └── RoleMiddleware.php          # Validasi peran admin/kader & status aktif
│   ├── Models/                             # 26 model Eloquent sesuai skema database
│   └── Services/
│       └── AuditLogger.php                 # Pencatat otomatis ke tabel audit_log
├── database/
│   ├── migrations/                         # 6 file migration (26 tabel + 3 SQL view)
│   └── seeders/                            # ReferensiSeeder & DummyDataSeeder
├── public/
│   ├── css/app.css                         # Hasil build Tailwind CSS offline
│   ├── js/chart.umd.min.js                 # Chart.js lokal
│   ├── js/offline-db.js                    # Utilitas IndexedDB & sync queue
│   ├── icons/melati-icon.svg               # Ikon PWA
│   ├── manifest.json                       # Manifest PWA
│   └── sw.js                               # Service Worker offline caching
├── resources/views/                        # Template Blade responsif (desktop & mobile)
├── routes/web.php                          # Definisi seluruh rute web & API sync
├── tests/Feature/PosyanduAppTest.php       # Pengujian otomatis fitur & integritas DB
├── 01_posyandu_melati_iva.sql              # Skrip SQL rancangan awal (referensi)
├── 02_data_dummy.sql                       # Data dummy SQL awal
├── 03_pengujian_database.sql               # 12 kelompok query uji SQL
├── 04_dokumentasi_database.md              # Dokumentasi Database Designer lengkap
└── backup_posyandu_melati_iva_lama.sql     # Backup otomatis database lama sebelum migrasi
```

---

## 4. Struktur Database (3NF, InnoDB, 26 Tabel + 3 View)

### Daftar 26 Tabel
- **Master & Referensi:** `pengguna`, `kader`, `kategori_peserta`, `jenis_imunisasi`, `jenis_penyakit`, `jenis_kegiatan`.
- **Peserta & Riwayat Dasar:** `peserta`, `riwayat_penyakit_peserta`, `riwayat_kehamilan`.
- **Kegiatan & Kehadiran:** `jadwal_kegiatan`, `detail_kegiatan`, `kehadiran_peserta`, `kehadiran_kader`.
- **Kunjungan & Pemeriksaan:** `kunjungan`, `pemeriksaan_bayi_balita`, `pemeriksaan_ibu_hamil`, `pemeriksaan_lansia`, `pemeriksaan_indera`, `skrining_ppok_puma`.
- **Pelayanan & Tindak Lanjut:** `riwayat_imunisasi`, `pemberian_vitamin`, `pemberian_pmt`, `penyuluhan`, `rujukan`.
- **Keamanan & Sinkronisasi:** `audit_log`, `sinkronisasi_data`.

### SQL Views
- `v_daftar_hadir_balita`
- `v_rekap_peserta_per_kategori`
- `v_riwayat_kunjungan_lengkap`

### Ringkasan Normalisasi (1NF → 3NF)
- **UNF → 1NF:** Formulir kertas yang menggabungkan identitas, penyakit, kunjungan bulanan, dan imunisasi dipisah agar setiap kolom atomik (tekanan darah menjadi `sistolik`/`diastolik`, RT/RW dipisah, imunisasi & penyakit menjadi baris terpisah).
- **2NF:** Semua tabel menggunakan primary key tunggal (`AUTO_INCREMENT`), tidak ada data identitas peserta yang diulang di tabel kunjungan/pemeriksaan/kehadiran.
- **3NF:** Nama kategori, imunisasi, penyakit, dan kegiatan diletakkan di tabel referensi; umur sekarang dihitung dinamis dari `tanggal_lahir`, sementara umur saat pemeriksaan & skor skrining disimpan sebagai snapshot medis historis.

### ERD (Mermaid)
```mermaid
erDiagram
    pengguna ||--o| kader : memiliki_profil
    pengguna ||--o{ audit_log : mencatat
    pengguna ||--o{ sinkronisasi_data : menyinkronkan
    kategori_peserta ||--o{ peserta : kategori_aktif
    kategori_peserta ||--o{ kunjungan : kategori_saat_periksa
    peserta ||--o{ riwayat_penyakit_peserta : memiliki
    jenis_penyakit ||--o{ riwayat_penyakit_peserta : dirujuk
    peserta ||--o{ riwayat_kehamilan : memiliki_episode
    peserta ||--o{ kunjungan : melakukan
    peserta ||--o{ kehadiran_peserta : hadir_di
    jadwal_kegiatan ||--o{ detail_kegiatan : mencakup
    jenis_kegiatan ||--o{ detail_kegiatan : dijadwalkan
    jadwal_kegiatan ||--o{ kehadiran_peserta : mencatat_peserta
    jadwal_kegiatan ||--o{ kehadiran_kader : mencatat_kader
    kader ||--o{ kehadiran_kader : bertugas_di
    jadwal_kegiatan ||--o{ kunjungan : menaungi
    kader ||--o{ kunjungan : mencatat_layanan
    kader ||--o{ penyuluhan : memberikan
    kunjungan ||--o| pemeriksaan_bayi_balita : hasil_balita
    kunjungan ||--o| pemeriksaan_ibu_hamil : hasil_bumil
    riwayat_kehamilan ||--o{ pemeriksaan_ibu_hamil : catatan_hamil
    kunjungan ||--o| pemeriksaan_lansia : hasil_bulanan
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

---

## 5. Hak Akses Pengguna
- **Admin:** Login/logout, mengelola akun kader & admin (`pengguna`), melihat `audit_log` dan `sinkronisasi_data`, serta seluruh akses operasional Posyandu.
- **Kader:** Login/logout, melihat & mengelola seluruh data peserta, pemeriksaan, pelayanan, kegiatan, dan laporan (**tidak dibatasi berdasarkan kader pembuat**).

### Akun Demo / Pengujian (bukan data produksi)
| Peran | Username | Password |
| :--- | :--- | :--- |
| Admin | `admin` | `admin12345` |
| Kader 1 | `kader1` | `kader12345` |
| Kader 2 | `kader2` | `kader12345` |

> **Wajib ganti password** seluruh akun demo sebelum aplikasi dipakai pada kegiatan nyata.

---

## 6. Dukungan Offline Sementara (2 Skenario)
1. **Internet mati, Wi-Fi LAN lokal aktif:** Komputer server XAMPP menjadi pusat jaringan. Semua HP/laptop kader membuka alamat IP lokal (contoh: `http://192.168.1.10:8000`) dan langsung membaca/menulis MySQL secara *real-time*.
2. **Benar-benar terputus dari server (mis. kunjungan rumah):** Buka menu **Mode Offline (PWA)** saat masih online untuk mengunduh cache daftar peserta ke **IndexedDB**. Saat offline, input kunjungan tersimpan lokal dengan `sync_id` (UUID v4) dan status `pending`. Saat terhubung kembali, klik **Sinkronkan Sekarang** untuk mengirim ke `POST /api/sync/push` — duplikasi otomatis dicegah dengan pemeriksaan `sync_id` unik di server.

---

## 7. Cara Menjalankan di XAMPP Lokal
1. Buka **XAMPP Control Panel**, klik **Start** pada **MySQL** (dan **Apache** jika memakai phpMyAdmin).
2. Buka folder proyek di terminal (PowerShell/CMD):
   ```powershell
   cd "g:\Drive Saya\Semester 5\Komputer dan Masyarakat\Posyandu"
   ```
3. Pastikan file `.env` mengarah ke database MySQL XAMPP:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=posyandu_melati_iva
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. *(Jika memasang di komputer baru)* Jalankan migrasi dan seeder:
   ```powershell
   C:\xampp\php\php.exe artisan migrate --seed
   ```
5. Jalankan server Laravel:
   ```powershell
   C:\xampp\php\php.exe artisan serve
   ```
   Untuk diakses dari HP kader dalam 1 jaringan Wi-Fi lokal:
   ```powershell
   C:\xampp\php\php.exe artisan serve --host=0.0.0.0 --port=8000
   ```
6. Buka browser ke `http://127.0.0.1:8000` (atau `http://<IP-LAPTOP>:8000` dari HP).
7. Cek database kapan saja melalui **phpMyAdmin** di `http://localhost/phpmyadmin`.

---

## 8. Backup dan Restore Database
- **Backup lewat phpMyAdmin:** Pilih `posyandu_melati_iva` → **Export** → **SQL** → **Go**.
- **Backup lewat CLI XAMPP:**
  ```bat
  C:\xampp\mysql\bin\mysqldump.exe -u root posyandu_melati_iva > D:\backup_posyandu.sql
  ```
- **Restore lewat phpMyAdmin:** Pilih database `posyandu_melati_iva` → **Import** → pilih file `.sql` → **Go**.
- **File backup database lama** tersimpan aman di `backup_posyandu_melati_iva_lama.sql`.

---

## 9. Pengujian Aplikasi
Jalankan pengujian otomatis (memakai `DatabaseTransactions` sehingga tidak mengotori database):
```powershell
C:\xampp\php\php.exe artisan test --filter=PosyanduAppTest
```
Pengujian mencakup:
- Redirect guest & login/logout Admin dan Kader
- Pembatasan hak akses (`403` untuk kader di halaman manajemen akun & audit)
- Konsistensi tepat **4 kategori peserta** (`BAYI`, `BALITA`, `BUMIL`, `LANSIA`)
- CRUD peserta tanpa NIK, penyimpanan pemeriksaan, serta **soft delete** yang tetap mempertahankan riwayat pemeriksaan
- Seluruh jenis laporan + ekspor **PDF** (`application/pdf`) dan **Excel/CSV** (`text/csv`)
- Halaman pelayanan, kegiatan, offline PWA, dan endpoint `POST /api/sync/push` termasuk pencegahan duplikasi `sync_id`.
