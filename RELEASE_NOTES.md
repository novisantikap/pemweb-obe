# Release Notes — SIPENSTOK UMKM (Bakpao Suka-Suka Kampung 4 Tarakan)
**Versi:** `v1.0.0-rc1` (Release Candidate 1)  
**Periode Pengembangan:** Minggu 9 – Minggu 15 (Pemrograman Web OBE)

---

## Ringkasan Rilis
Rilis `v1.0.0-rc1` menandai penyelesaian sistem informasi manajemen stok, katalog produk, dan pencatatan pemesanan berbasis web untuk **UMKM Bakpao Suka-Suka Kampung 4 Tarakan**, lengkap dengan autentikasi berbasis *role*, REST API PHP 8.4 (PDO), pengamanan aplikasi, pengujian fungsional, serta dokumentasi rilis dan *fallback* lokal.

---

## Sorotan Perubahan (Minggu 9 – Minggu 15)

### Minggu 9–10: Fondasi Backend PHP, Konfigurasi & Basis Data MySQL
- Menyiapkan lingkungan pengembangan lokal menggunakan **Laragon 5**, **PHP 8.4**, dan **MySQL** (`pemweb_obe.sql`) serta pemisahan konfigurasi sensitif melalui `.env` / `config/database.php`.
- Merancang struktur tabel utama (`produk`, `users`, dan entitas pesanan/mitra) serta menggunakan **PDO Prepared Statement** untuk mencegah celah *SQL Injection*.

### Minggu 11–12: Pengembangan REST API & Integrasi Antarmuka Frontend
- Membangun *endpoint* REST API di folder `api/` (`index.php`, `health.php`, `produk.php`, `pesanan.php`) yang mendukung operasi CRUD, filter kategori/kondisi stok, dan *pagination*.
- Menghubungkan antarmuka katalog, detail stok, mode tema *light/dark*, dan alur pemesanan (`index.html`, `menu.html`, `pesan.html`, dan modul `js/`) ke layanan backend secara dinamis.

### Minggu 13–14: Autentikasi Role, Hardening Keamanan & Pengujian
- Menambahkan sistem autentikasi berbasis sesi (`api/login.php`, `api/logout.php`, `api/me.php`, `config/auth.php`) dengan pembagian hak akses (*role* `admin` dan `petugas`) serta *seeding* akun uji (`seed_user.php`, `seed_petugas.php`).
- Melakukan *security review* dan *hardening* (validasi input server-side, pembatasan metode HTTP, penyembunyian detail *error* internal pada respons JSON, serta pengaturan *cookie* sesi `httponly` dan `samesite`).
- Menyusun dan menjalankan skenario pengujian positif maupun negatif pada `TEST_PLAN.md`.

### Minggu 15: Finalisasi Rilis, Dokumentasi & Refactoring (`v1.0.0-rc1`)
- Melengkapi dokumen `DEFINITION_OF_DONE.md`, `AI_USAGE_LOG.md`, dan `README.md` (13 poin wajib termasuk ERD, dokumentasi API, panduan pengguna, *deployment* InfinityFree, *fallback* lokal Laragon 5, dan pemetaan konsep *framework*).
- Melakukan *refactoring* pengiriman respons JSON dan validasi payload berulang pada *endpoint* API (`api/me.php` dan `api/produk.php`) tanpa mengubah *behavior*.
- Menandai rilis stabil kandidat dengan tag Git **`v1.0.0-rc1`** serta memverifikasi *live deployment* (`http://sipenstok-novi.infinityfreeapp.com`) dan *fallback* lokal (`http://localhost/pemweb-obe/`).

---

## Cara Verifikasi & Fallback Rilis
- **Live Deployment:** `http://sipenstok-novi.infinityfreeapp.com`
- **Fallback Lokal:** Aktifkan Apache & MySQL di Laragon 5 (PHP 8.4), pastikan database `pemweb_obe` terimpor, lalu akses `http://localhost/pemweb-obe/`.