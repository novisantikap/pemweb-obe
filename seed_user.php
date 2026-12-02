<?php
// seed_user.php
require_once __DIR__ . '/config/database.php';

try {
    $nama = 'Admin SIPENSTOK';
    $email = 'admin@umkm.com';
    $passwordPlain = 'password123'; // Password asli untuk uji coba
    $role = 'admin';                  // Level akses: admin / petugas

    // Hash password menggunakan password_hash (standar aman PHP)
    $passwordHash = password_hash($passwordPlain, PASSWORD_DEFAULT);

    // Masukkan ke tabel users
    $stmt = db()->prepare('INSERT INTO users (nama, email, password_hash, role) VALUES (:nama, :email, :password_hash, :role)');
    $stmt->execute([
        'nama' => $nama,
        'email' => $email,
        'password_hash' => $passwordHash,
        'role' => $role
    ]);

    echo "Berhasil membuat user seed! Email: $email | Password: $passwordPlain | Role: $role";

} catch (Throwable $e) {
    echo "Gagal membuat user: " . $e->getMessage();
}