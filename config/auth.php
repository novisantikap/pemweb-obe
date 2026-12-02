<?php
// config/auth.php

// Helper untuk memastikan user sudah login
function requireLogin(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (empty($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode([
            'status' => 'error',
            'error' => 'Silakan login terlebih dahulu'
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
}

// Helper untuk memastikan user memiliki role yang sesuai
function requireRole(array $roles): void {
    // Pastikan user sudah login dulu
    requireLogin();

    if (!in_array($_SESSION['role'] ?? '', $roles, true)) {
        http_response_code(403);
        echo json_encode([
            'status' => 'error',
            'error' => 'Akses ditolak: Anda tidak memiliki hak akses ke resource ini'
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
}

// Membuat / mengambil CSRF token berbasis session
function csrfToken(): string {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

// Memverifikasi CSRF token dengan hash_equals()
function verifyCsrfToken(?string $token): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $sessionToken = $_SESSION['csrf'] ?? '';
    if (!is_string($token) || $sessionToken === '' || !hash_equals($sessionToken, $token)) {
        http_response_code(403);
        echo json_encode([
            'status' => 'error',
            'error' => 'Permintaan tidak valid (CSRF token tidak cocok)'
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
}