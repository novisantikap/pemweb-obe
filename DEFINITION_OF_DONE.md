# Definition of Done (DoD) — SIPENSTOK UMKM (`pemweb-obe`)

Sebuah fitur / rilis proyek SIPENSTOK UMKM dianggap **Done** apabila memenuhi seluruh kriteria berikut:

## 1. Fungsionalitas & Integrasi Full-Stack
- [ ] Fitur utama (katalog produk/stok, pencarian/filter, alur pemesanan, dan autentikasi/role) terhubung antara frontend, REST API PHP/PDO, dan database MySQL.
- [ ] Alur *happy path*, validasi input, dan *negative test* (`NEG-01`, `NEG-02`, serta `TC-01` s.d. `TC-12`) sudah diuji dan lulus.
- [ ] Tampilan responsif pada *desktop* maupun layar sempit (`320px` / *mobile*) tanpa *horizontal overflow* yang merusak tata letak.

## 2. Keamanan & Penanganan Error
- [ ] Query database menggunakan *prepared statement* (PDO) dan input pengguna divalidasi/disanitasi.
- [ ] Hak akses/role (`admin`, `petugas`, `viewer`) tervalidasi pada endpoint modifikasi/penghapusan.
- [ ] Mode *production* aktif (`APP_ENV=production`, `APP_DEBUG=false`, `display_errors=Off`) sehingga detail *error* internal/SQL tidak bocor ke *client*.
- [ ] File sensitif (`.env`, kredensial, folder internal) tidak terekspos ke publik.

## 3. Code Review & Kualitas Kode
- [ ] Kode telah diperiksa melalui *code review*/*peer review* dan duplikasi kode telah di-*refactor* tanpa mengubah *behavior*.
- [ ] Tidak ada *syntax error* PHP (terverifikasi lokal maupun CI `PHP Syntax & Basic Test`).

## 4. Dokumentasi & Bukti Proses
- [ ] `README.md` (13 bagian wajib + *screenshot* + URL *deployment* + panduan *fallback* Laragon 5 & PHP 8.4), API docs, user guide, ERD, dan `AI_USAGE_LOG.md` tersedia dan mutakhir.
- [ ] Bukti *testing* & *security before–after* (Modul 13–14) terdokumentasi dengan jelas.

## 5. Deployment, Release Candidate & Fallback Demo
- [ ] Aplikasi dan database sudah ter-*deploy* dan dapat diakses di URL *production* (`http://sipenstok-novi.infinityfreeapp.com`).
- [ ] *Fallback* lokal di Laragon 5 (`C:\laragon\www\pemweb-obe`, PHP 8.4) serta *export* database siap digunakan saat demo.
- [ ] Tag rilis `v1.0.0-rc1` dibuat pada repositori Git.

## Catatan Prioritas Rilis (`v1.0.0-rc1`)
- Checklist DoD ini menjadi acuan kelulusan akhir proyek **SIPENSTOK UMKM** (`pemweb-obe`) sebelum tag `v1.0.0-rc1` dibuat dan dipresentasikan.