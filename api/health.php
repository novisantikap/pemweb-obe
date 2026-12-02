<?php
declare(strict_types=1);

// Menentukan bahwa respon server berupa format JSON
header('Content-Type: application/json; charset=utf-8');

// Mengirimkan HTTP status code 200 OK
http_response_code(200);

// Mengembalikan status kesehatan API Bakpao Suka-Suka
echo json_encode([
    'status' => 'ok',
    'service' => 'SIPENSTOK UMKM API - Bakpao Suka-Suka',
    'timestamp' => date('Y-m-d H:i:s')
], JSON_UNESCAPED_UNICODE);
exit;