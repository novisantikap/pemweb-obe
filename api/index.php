<?php
declare(strict_types=1);

// Menentukan bahwa respon server berupa format JSON dengan encoding UTF-8
header('Content-Type: application/json; charset=utf-8');

// Mengirimkan status code HTTP 200 OK
http_response_code(200);

// Menampilkan respon JSON pembuka layanan REST API Bakpao Suka-Suka
echo json_encode([
    'status' => 'success',
    'message' => 'Selamat datang di REST API SIPENSTOK UMKM - Bakpao Suka-Suka Kampung 4 Tarakan',
    'version' => '1.0.0',
    'server_time' => date('Y-m-d H:i:s')
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
exit;