# SIPENSTOK UMKM — Bakpao Suka-Suka

Aplikasi web full-stack untuk pengelolaan stok harian, katalog produk, dan alur pemesanan UMKM **Bakpao Suka-Suka** di Tarakan (`pemweb-obe`).

## 1. Nama dan Tujuan Aplikasi
**SIPENSTOK UMKM** bertujuan membantu pencatatan stok produk, penelusuran katalog, serta pencatatan pemesanan secara terstruktur antara antarmuka pengguna, REST API PHP (PDO), dan basis data MySQL.

## 2. Masalah / Pengguna Sasaran
- **Masalah:** Pencatatan stok, status ketersediaan produk, dan data pesanan UMKM yang masih tersebar atau berpotensi tidak konsisten antar-tampilan.
- **Pengguna Sasaran:** Pemilik/admin UMKM, petugas operasional, serta pengunjung/pelanggan yang melihat katalog dan melakukan pemesanan.

## 3. Fitur Utama
- Tampilan katalog produk dan status stok (`Tersedia`, `Menipis`, `Habis`) dengan pencarian dan penyaringan interaktif.
- Alur pemesanan produk dan pengelolaan data melalui REST API PHP/PDO dan MySQL.
- Autentikasi dan pembatasan akses berbasis peran (`role`), serta penanganan *error* yang aman pada mode *production*.

## 4. Arsitektur / Stack
- **Frontend:** HTML5, CSS3, dan JavaScript.
- **Backend & Database:** PHP 8.4 (PDO) dan MySQL (`pemweb_obe.sql`, `pesanan.sql`).
- **Environment:** Laragon 5 + Apache (`http://localhost/pemweb-obe/`) untuk pengembangan/fallback lokal dan *hosting* publik untuk *production*.

## 5. Persyaratan dan Instalasi (Laragon 5 + PHP 8.4)
1. Instal **Laragon 5** dan aktifkan layanan **Apache** serta **MySQL** dengan **PHP 8.4**.
2. Tempatkan repositori proyek di `C:\laragon\www\pemweb-obe`.
3. Buat basis data di MySQL/HeidiSQL/phpMyAdmin lalu impor berkas SQL dari folder `database/`.
4. Salin `.env.example` menjadi `.env` dan sesuaikan kredensial basis data lokal.
5. Akses aplikasi melalui `http://localhost/pemweb-obe/`.

## 6. Konfigurasi Environment
- Gunakan konfigurasi *development* saat pengembangan lokal di Laragon.
- Untuk lingkungan *production*, atur `APP_ENV=production`, `APP_DEBUG=false`, serta nonaktifkan tampilan *error* mentah (`display_errors=Off`) agar detail internal server/SQL tidak bocor ke *client*.

## 7. Skema Database / Migration
- Berkas skema/data tersedia di direktori `database/` (antara lain `pemweb_obe.sql` dan `pesanan.sql`).
- Impor berkas `.sql` ke basis data MySQL target sebelum menjalankan fitur API dan transaksi/pesanan.

## 8. Dokumentasi API
| Method | Endpoint | Tujuan | Auth/Role | Request | Response | Status Code |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| GET | `api/produk.php` | Mengambil daftar produk/stok | Publik / Terautentikasi | Query parameter opsional (filter/ID) | JSON daftar produk atau detail item | `200`, `400`, `404`, `500` |
| POST | `api/produk.php` | Menambah atau memproses data produk/pesanan | Sesuai role/endpoint | JSON / form payload tervalidasi | JSON status dan data hasil proses | `200`, `201`, `400`, `401`, `403` |

*(Sesuaikan baris tabel di atas apabila ada nama/endpoint API tambahan pada repositori `pemweb-obe`.)*

## 9. Akun Demo / Role
- Aplikasi mendukung pengelolaan akses berbasis *role* (seperti `admin`, `petugas`, dan akses pengunjung/katalog) melalui mekanisme autentikasi (`auth.php` / *endpoint* terkait). Gunakan akun uji lokal khusus pengembangan/demo dan jangan cantumkan kredensial rahasia *production*.

## 10. Testing, Security, Deployment & Fallback Lokal
- **URL Deployment (Production):** `http://sipenstok-novi.infinityfreeapp.com`
- **Screenshot Aplikasi:** *(Sertakan tangkapan layar tampilan katalog/aplikasi SIPENSTOK UMKM di sini.)*
- **Ringkasan Before–After (Modul 13–14):**
  - *Keamanan & Error Handling:* Sebelumnya pesan *error* teknis/SQL (seperti `SQLSTATE[HY000] [1049]`) dapat muncul saat terjadi gangguan; setelah perbaikan, mode *production* (`APP_ENV=production`, `APP_DEBUG=false`, `display_errors=Off`) aktif dan respons *error*/akses tidak valid menampilkan pesan aman tanpa detail internal.
  - *Performa & Pengujian:* Pengujian fungsional, *negative test*, dan audit performa/aksesibilitas menunjukkan peningkatan metrik setelah optimasi aset/payload serta kelulusan alur regresi dan CI.
- **Langkah Fallback Demo Lokal (Laragon 5 + PHP 8.4):**
  1. Jika koneksi internet atau layanan *hosting* terkendala saat presentasi, buka **Laragon 5** dan jalankan **Apache** + **MySQL** (PHP 8.4).
  2. Pastikan folder `C:\laragon\www\pemweb-obe` sinkron dan basis data lokal sudah diimpor dari *export* SQL *development*.
  3. Buka `http://localhost/pemweb-obe/` di *browser* untuk menjalankan demo penuh secara lokal.

## 11. Kontributor
- **Novi Santika Pratiwi** — Mahasiswa Teknik Komputer, Universitas Borneo Tarakan.

## 12. AI Usage Disclosure
- Bantuan AI digunakan untuk membantu merapikan struktur dokumentasi, menyusun draf catatan *review*/*testing*, dan mempercepat penyusunan teknis, dengan seluruh kode, konfigurasi, dan hasil pengujian diverifikasi langsung oleh pengembang. Rincian lengkap dicatat pada `AI_USAGE_LOG.md`.

## 13. Lisensi / Sumber Aset
- Kode proyek disusun untuk keperluan akademik mata kuliah Pemrograman Web (OBE) di Universitas Borneo Tarakan.
- Aset gambar produk dan logo pada repositori (seperti `bakpao-*.png` dan `logo bss.png`) digunakan untuk keperluan prototipe/aplikasi UMKM **Bakpao Suka-Suka**.


## ERD / Relasi Basis Data
Struktur basis data pada `database/` (`pemweb_obe.sql`, `pesanan.sql`) menghubungkan entitas utama aplikasi[cite: 6, 20]:
- **Pengguna & Peran (`users` / `role`):** Menyimpan data akun, autentikasi, serta hak akses/peran (`admin`, `petugas`, pengguna/pengunjung).
- **Produk & Stok (`produk`):** Menyimpan informasi produk UMKM (nama, kategori/varian, harga, jumlah/status stok, aset gambar).
- **Pesanan (`pesanan` & detail item):** Mencatat transaksi/pemesanan produk beserta status dan relasi ke data produk/pengguna.

## API Docs (Endpoint Aktual)
| Method | Endpoint | Tujuan | Auth/Role | Request | Response | Status Code |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| POST | `api/login.php` | Autentikasi masuk pengguna | Publik | Kredensial login (`email`/`username`, `password`) | JSON status login & data sesi/user | `200`, `400`, `401` |
| POST | `api/logout.php` | Mengakhiri sesi pengguna | Terautentikasi | Request logout / sesi aktif | JSON konfirmasi logout | `200`, `401` |
| GET | `api/me.php` | Mengambil profil & status sesi aktif | Terautentikasi | Session aktif | JSON data user/role aktif | `200`, `401` |
| GET | `api/produk.php` | Mengambil daftar atau detail produk/stok | Publik / Terautentikasi | Query parameter opsional (`id`, filter, `limit`) | JSON daftar produk atau detail item | `200`, `400`, `404`, `500` |
| POST / PUT / DELETE | `api/produk.php` | Mengelola data produk/stok | Admin / Petugas | Payload JSON/form tervalidasi | JSON status & data hasil perubahan | `200`, `201`, `400`, `401`, `403`, `404` |
| GET / POST | `api/pesanan.php` | Melihat atau membuat data pesanan | Sesuai aturan endpoint | Data pesanan & item tervalidasi | JSON status & data pesanan | `200`, `201`, `400`, `401`, `403`, `422` |
| GET | `api/health.php` | Memeriksa status kesehatan aplikasi/API | Publik / Internal | Request GET | JSON status aplikasi | `200`, `500` |

## User Guide (Panduan Singkat Pengguna)
1. **Melihat Katalog & Stok:** Buka halaman utama (`index.html` / `menu.html`), lalu gunakan fitur pencarian atau filter kategori/status stok untuk mengecek ketersediaan bakpao[cite: 20].
2. **Membuat Pesanan:** Pilih produk pada halaman pemesanan (`pesan.html`), isi data pemesan dan jumlah sesuai stok yang tersedia, lalu kirim pesanan[cite: 20, 21].
3. **Masuk & Mengelola Data (Admin/Petugas):** Masuk melalui halaman login dengan akun sesuai peran (`role`), kelola data produk/stok serta pantau pesanan, lalu lakukan *logout* setelah selesai.

## Pemetaan Fitur ke Konsep Framework (Tanpa Migrasi)

1. **Katalog Produk, Filter Stok & Detail (`index.html`, `menu.html`, `js/pages/menu.js`, `js/ui/kartuProduk.js`, `api/produk.php`)**
   - **Konsep Framework:** *Component* (kartu produk, tombol filter *Semua / Tersedia / Hampir Habis*, dan panel detail), *State/Props* (data stok dan status detail), serta *Controller / API Resource* (`api/produk.php`).
   - **Manfaat:** Tampilan kartu, tema *light/dark*, dan panel detail lebih konsisten antar-halaman serta lebih mudah dipecah per komponen UI.
   - **Trade-off:** Menambah *build step/tooling* dan kompleksitas awal dibanding skrip JS + PHP 8.4 (PDO) yang langsung jalan di Laragon 5 dan *hosting*.

2. **Alur Pemesanan & Pengurangan Stok (`pesan.html`, `js/pages/pesan.js`, `js/services/pesananService.js`, `src/PesananRepository.php`, `api/pesanan.php`)**
   - **Konsep Framework:** *Route*, *Controller / Form Request Validation* (validasi jumlah pesanan terhadap sisa stok), serta *Model / ORM & Database Transaction* (pencatatan pesanan dan pembaruan stok secara atomik).
   - **Manfaat:** Validasi input dan transaksi basis data lebih terstruktur, mengurangi risiko stok tidak sinkron saat pesanan masuk bersamaan, serta lebih mudah diuji.
   - **Trade-off:** Menambah lapisan abstraksi (*ORM/service container*) dengan *overhead* sumber daya lebih tinggi di lingkungan *hosting* sederhana dan *debugging* awal yang lebih berlapis.

3. **Autentikasi, Sesi & Akses Berbasis Role (`config/auth.php`, `api/login.php`, `api/logout.php`, `api/me.php`, `seed_user.php`, `seed_petugas.php`)**
   - **Konsep Framework:** *Middleware / Guard* (pengecekan sesi aktif dan peran sebelum mengakses *endpoint* terbatas), *Auth Controller*, serta *Model User & Seeder*.
   - **Manfaat:** Proteksi *route/endpoint* lebih terpusat sehingga meminimalkan lupa cek *role*, serta *seeding* data uji lebih rapi.
   - **Trade-off:** Konfigurasi *guard/middleware* awal lebih ketat dan bisa terasa berlebih untuk skala UMKM kecil dengan *fallback* lokal cepat di Laragon 5.