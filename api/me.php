<?php
// api/me.php
header('Content-Type: application/json; charset=utf-8');

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/config/auth.php';

function kirimJsonMe(int $kode, array $payload): never
{
    http_response_code($kode);
    echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

// Pastikan user sudah login
requireLogin();

$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'GET') {
    kirimJsonMe(405, [
        'status' => 'error',
        'message' => 'Metode HTTP tidak diizinkan. Gunakan GET.'
    ]);
}

try {
    $userId = $_SESSION['user_id'];

    // Ambil data user dari database TANPA password_hash
    $stmt = db()->prepare('SELECT id, nama, email, role, created_at FROM users WHERE id = :id');
    $stmt->execute(['id' => $userId]);
    $user = $stmt->fetch();

    if (!$user) {
        kirimJsonMe(404, [
            'status' => 'error',
            'message' => 'User tidak ditemukan'
        ]);
    }

    kirimJsonMe(200, [
        'status' => 'success',
        'data' => $user
    ]);
} catch (Throwable $e) {
    kirimJsonMe(500, [
        'status' => 'error',
        'message' => 'Terjadi kesalahan internal pada server: ' . $e->getMessage()
    ]);
}