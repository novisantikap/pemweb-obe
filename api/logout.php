<?php
// api/logout.php
header('Content-Type: application/json; charset=utf-8');

// Logout via POST (setelah memastikan request sah)
$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'message' => 'Metode HTTP tidak diizinkan. Gunakan POST untuk logout.'
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

session_start();

// Kosongkan semua data session
$_SESSION = [];

// Hapus cookie session di browser jika ada
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 42000,
        'path' => $params['path'],
        'domain' => $params['domain'],
        'secure' => (bool)$params['secure'],
        'httponly' => (bool)$params['httponly'],
        'samesite' => $params['samesite'] ?? 'Lax',
    ]);
}

// Hancurkan session di server
session_destroy();

http_response_code(200);
echo json_encode([
    'status' => 'success',
    'message' => 'Logout berhasil'
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

