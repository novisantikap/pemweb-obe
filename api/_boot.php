<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/src/PesananRepository.php';

header('Content-Type: application/json; charset=utf-8');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'path' => '/']);
session_start();

function kirim(int $kode, array $isi): never {
    http_response_code($kode);
    echo json_encode($isi, JSON_UNESCAPED_UNICODE);
    exit;
}

function wajibAdmin(): void {
    if (empty($_SESSION['admin'])) kirim(401, ['status' => 'error', 'message' => 'Silakan masuk sebagai admin dulu.']);
}

// Detail error hanya ke log server, pengguna cukup pesan umum.
set_exception_handler(function (Throwable $e): void {
    error_log($e->getMessage());
    kirim(500, ['status' => 'error', 'message' => 'Terjadi masalah di server.']);
});
