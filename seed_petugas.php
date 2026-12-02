<?php
require_once __DIR__ . '/config/database.php';
$hash = password_hash('password123', PASSWORD_DEFAULT);
$stmt = db()->prepare('INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)');
$stmt->execute(['Petugas Lapangan', 'petugas@umkm.com', $hash, 'petugas']);
echo "Berhasil membuat user petugas!";