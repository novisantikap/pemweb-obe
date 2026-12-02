# TEST PLAN — SIPENSTOK UMKM (`pemweb-obe`)

- **Aplikasi:** SIPENSTOK UMKM (`pemweb-obe`)
- **Lingkungan Baseline:** Laragon 5 (`http://localhost/pemweb-obe/`), PHP 8.4
- **Fokus Pengujian:** Authentication, Role/Access Control, CRUD/Data Produk & Pesanan, Validasi Input, Error Handling API, Empty State, dan Responsive Layout (termasuk 320px).

## 1. Cakupan Fitur Utama
1. **Autentikasi & Sesi (`api/login.php`, `api/logout.php`, `api/me.php`)**
   - Login dengan kredensial valid dan tidak valid; pengecekan sesi aktif.
2. **Otorisasi / Role (`config/auth.php`, `api/produk.php`)**
   - Pembatasan akses endpoint modifikasi (`POST`/`PUT`/`DELETE`) agar akun `viewer` tidak bisa mengubah/menghapus data.
3. **Katalog & Pencarian/Filter Produk (`index.php` / halaman katalog, `js/app.js`, `api/produk.php`)**
   - Menampilkan daftar produk, detail item, pencarian, filter kategori, pengaturan jumlah tampil (`limit`), serta kondisi *empty state*.
4. **Form Pemesanan (`pesan.html` / form pesanan, `js/app.js`, `src/PesananRepository.php`, `api/pesanan.php`)**
   - Validasi input form pesanan (nama, menu, jumlah, no. WA, tanggal ambil) dan penyimpanan pesanan.
5. **Responsif & Error Handling**
   - Tampilan pada lebar layar sempit (misalnya `320px` tanpa *horizontal scroll*) dan penanganan error API/database secara aman/generik.

## 2. Kategori Risiko & Skenario Uji
- **Happy Path:** Login berhasil, daftar produk tampil, pesanan valid tersimpan.
- **Negative / Invalid Input:** Password salah (`401`), field wajib kosong (`422` / validasi form gagal).
- **Unauthorized Access:** Akun `viewer` mencoba `DELETE` produk (`403 Forbidden`) atau akses tanpa login (`401`).
- **Empty State:** Pencarian/filter tanpa hasil menampilkan pesan kosong yang jelas tanpa error.
- **API / Dependency Error:** Gangguan koneksi/API menampilkan pesan error generik tanpa membocorkan detail teknis.
- **Responsive Flow:** Tampilan `320px` tetap rapi tanpa *horizontal scroll*.

## 3. Baseline Hasil Pengujian Lokal (`http://localhost/pemweb-obe/`)

- **Lingkungan Uji:** Laragon 5, PHP 8.4, Apache & MySQL lokal, browser + DevTools, dan Thunder Client[cite: 16, 17, 24].

| ID | Skenario / Fitur | Expected Result | Actual Result (Baseline Lokal) | Status |
| :--- | :--- | :--- | :--- | :--- |
| **TC-01** | Login dengan email & password valid (`POST /api/login.php`) | Status `200 OK`, sesi aktif, dan data user/dashboard tampil | Status `200 OK`, JSON `status: "success"`, `Login berhasil`, data user `role: "viewer"` tampil di Thunder Client[cite: 25] | Pass |
| **TC-02** | Login dengan password salah (`POST /api/login.php`) | Ditolak (`401`), pesan error generik tanpa detail sistem | Status `401 Unauthorized`, JSON `status: "error"` dengan pesan `"Email atau password salah"` di Thunder Client[cite: 25] | Pass |
| **TC-03** | Akses endpoint terproteksi tanpa login | Ditolak (`401 Unauthorized`), meminta login terlebih dahulu | Status `401 Unauthorized`, JSON `status: "error"` dengan pesan `"Silakan login terlebih dahulu"` di Thunder Client[cite: 25] | Pass |
| **TC-04** | Akun `viewer` melakukan `DELETE` pada `api/produk.php` | Ditolak (`403 Forbidden`), akses ditolak untuk role `viewer` | Status `403 Forbidden`, JSON `status: "error"` dengan pesan `"Akses ditolak: Anda tidak memiliki hak akses ke resource ini"` di Thunder Client[cite: 25] | Pass |
| **TC-05** | Memuat halaman utama & katalog produk di `http://localhost/pemweb-obe/` | Halaman utama & daftar produk tampil tanpa error konsol/server | Katalog produk tampil di browser dan log konsol menampilkan data produk tanpa error[cite: 16, 26] | Pass |
| **TC-06** | Melihat detail produk (`Lihat Detail` / `detailContainer`) | Detail kategori, lokasi outlet, dan status stok tampil aman sebagai teks | Detail kategori, lokasi outlet, dan status stok tampil rapi pada kartu produk di browser[cite: 26] | Pass |
| **TC-07** | Mencari produk berdasarkan kata kunci (`searchInput`) | Daftar produk terfilter sesuai kata kunci yang dimasukkan | Daftar produk tersaring sesuai kata kunci pencarian di browser[cite: 26] | Pass |
| **TC-08** | Pencarian/filter produk dengan hasil kosong | Menampilkan pesan kosong/tidak ada data dengan rapi tanpa error | Pencarian tanpa hasil tertangani tanpa error pada tampilan katalog[cite: 26] | Pass |
| **TC-09** | Submit form pesanan dengan field wajib kosong / tidak valid | Ditolak/gagal submit, muncul pesan error validasi pada form/field | Form menolak submit dan menampilkan pesan validasi pada field yang kosong/tidak valid[cite: 26] | Pass |
| **TC-10** | Submit form pesanan dengan data valid (`formPesanan`) | Pesanan tersimpan dan ringkasan pesanan tampil dengan aman | Pesanan berhasil disimpan dan ringkasan pesanan tampil di halaman[cite: 26] | Pass |
| **TC-11** | Respons API saat terjadi error / gangguan database | Status error server/API tertangani dan klien menampilkan pesan generik | Status `500 Internal Server Error` muncul saat simulasi `DB_NAME` tidak ditemukan; pesan masih memuat detail `SQLSTATE[HY000] [1049]` (dicatat untuk diperbaiki)[cite: 27] | Noted |
| **TC-12** | Tampilan halaman utama pada lebar layar `320px` (DevTools) | Tata letak menyesuaikan layar sempit tanpa *horizontal scroll* berlebih | Tampilan menyesuaikan lebar `320px` di DevTools tanpa *horizontal scroll* berlebih[cite: 17, 27] | Pass |

### Negative Test Tambahan

| ID Test | Skenario Pengujian (Negative Test) | Input / Aksi | Hasil yang Diharapkan (Expected Result) |
| :--- | :--- | :--- | :--- |
| **NEG-01** | Pengajuan pesanan melebihi stok produk tersedia | Memilih menu dengan stok terbatas (misalnya *Bakpao Kacang Tanah* dengan stok `7`) lalu mengirim `jumlah = 50` pada form pemesanan | Sistem menolak transaksi (HTTP 400/422), menampilkan pesan validasi bahwa jumlah melebihi stok tersedia, dan stok pada database tidak berubah menjadi minus |
| **NEG-02** | Unggah bukti pembayaran QRIS dengan format file tidak valid | Memilih metode bayar `QRIS` lalu mengunggah file non-gambar (misalnya `bukti.pdf` atau `skrip.php`) | Sistem menolak file, menampilkan pesan peringatan bahwa format harus berupa gambar valid, dan file tidak tersimpan ke folder penyimpanan aplikasi |