<?php
// api/produk.php
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
error_reporting(0);

header('Content-Type: application/json; charset=utf-8');

// Memanggil koneksi database dan helper auth dari folder config/
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/config/auth.php';

$method = $_SERVER['REQUEST_METHOD'];

// 1. Jika diakses lewat browser (GET tanpa parameter khusus)
if ($method === 'GET' && !isset($_GET['id']) && !isset($_GET['kategori']) && !isset($_GET['kondisi']) && !isset($_GET['page'])) {
    $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
    if (strpos($accept, 'text/html') !== false) {
        http_response_code(200);
        echo json_encode([
            'status' => 'info',
            'message' => 'Endpoint API SIPENSTOK Produk aktif. Gunakan metode GET untuk mengambil data, POST untuk menambah, PUT/PATCH untuk mengubah, atau DELETE untuk menghapus.'
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
}

try {
    // 2. BLOK PENANGANAN GET (Collection, Filter, Pagination, & By ID)
    if ($method === 'GET') {
        if (isset($_GET['id']) && $_GET['id'] !== '') {
            $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
            if ($id === false) {
                http_response_code(400);
                echo json_encode([
                    'status' => 'error',
                    'message' => 'ID produk tidak valid'
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                exit;
            }

            $stmt = db()->prepare("SELECT * FROM produk WHERE id = :id");
            $stmt->execute(['id' => $id]);
            $data = $stmt->fetch();

            if (!$data) {
                http_response_code(404);
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Data produk tidak ditemukan'
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                exit;
            }

            echo json_encode([
                'status' => 'success',
                'data' => $data
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            exit;
        }

        $kategori = $_GET['kategori'] ?? null;
        $kondisi = $_GET['kondisi'] ?? null;
        
        // Parameter Pagination Sederhana (Latihan E.1)
        $limit = filter_var($_GET['limit'] ?? 10, FILTER_VALIDATE_INT) ?: 10;
        $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT) ?: 1;
        $offset = ($page - 1) * $limit;

        $sql = "SELECT id, nama, kategori, jumlah, harga, kondisi, created_at FROM produk WHERE 1=1";
        $params = [];

        if ($kategori !== null && $kategori !== '') {
            $sql .= " AND kategori = :kategori";
            $params[':kategori'] = $kategori;
        }

        if ($kondisi !== null && $kondisi !== '') {
            $sql .= " AND kondisi = :kondisi";
            $params[':kondisi'] = $kondisi;
        }

        // Tambahkan LIMIT dan OFFSET untuk pagination
        $sql .= " ORDER BY id DESC LIMIT :limit OFFSET :offset";

        $stmt = db()->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        $data = $stmt->fetchAll();

        echo json_encode([
            'status' => 'success',
            'page' => $page,
            'limit' => $limit,
            'total' => count($data),
            'data' => $data
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 3. BLOK PENANGANAN POST (Tambah Data Baru - Dilindungi Role)
    if ($method === 'POST') {
        requireRole(['admin', 'petugas']);

        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

        $nama = trim((string)($input['nama'] ?? ''));
        $kategori = trim((string)($input['kategori'] ?? ''));
        $jumlah = filter_var($input['jumlah'] ?? null, FILTER_VALIDATE_INT);
        $harga = filter_var($input['harga'] ?? null, FILTER_VALIDATE_INT);
        $kondisi = trim((string)($input['kondisi'] ?? 'Baik'));

        if ($nama === '' || $kategori === '' || $jumlah === false || $jumlah < 0 || $harga === false || $harga < 0) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'message' => 'Data produk tidak valid (nama, kategori, jumlah, dan harga wajib diisi dengan benar)'
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            exit;
        }

        $stmt = db()->prepare(
            'INSERT INTO produk (nama, kategori, jumlah, harga, kondisi) VALUES (:nama, :kategori, :jumlah, :harga, :kondisi)'
        );
        $stmt->execute([
            'nama' => $nama,
            'kategori' => $kategori,
            'jumlah' => $jumlah,
            'harga' => $harga,
            'kondisi' => $kondisi
        ]);

        $newId = db()->lastInsertId();

        http_response_code(201);
        echo json_encode([
            'status' => 'success',
            'message' => 'Data produk berhasil ditambahkan',
            'data' => [
                'id' => (int)$newId,
                'nama' => $nama,
                'kategori' => $kategori,
                'jumlah' => $jumlah,
                'harga' => $harga,
                'kondisi' => $kondisi
            ]
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 4. BLOK PENANGANAN PUT / PATCH (Update Data Berdasarkan ID - Dilindungi Role)
    if ($method === 'PUT' || $method === 'PATCH') {
        requireRole(['admin', 'petugas']);

        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if ($id === false || $id <= 0) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'message' => 'ID produk untuk update tidak valid'
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

        $nama = trim((string)($input['nama'] ?? ''));
        $kategori = trim((string)($input['kategori'] ?? ''));
        $jumlah = filter_var($input['jumlah'] ?? null, FILTER_VALIDATE_INT);
        $harga = filter_var($input['harga'] ?? null, FILTER_VALIDATE_INT);
        $kondisi = trim((string)($input['kondisi'] ?? 'Baik'));

        if ($nama === '' || $kategori === '' || $jumlah === false || $jumlah < 0 || $harga === false || $harga < 0) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'message' => 'Data update tidak valid (nama, kategori, jumlah, dan harga wajib diisi dengan benar)'
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            exit;
        }

        $cekStmt = db()->prepare("SELECT id FROM produk WHERE id = :id");
        $cekStmt->execute(['id' => $id]);
        if (!$cekStmt->fetch()) {
            http_response_code(404);
            echo json_encode([
                'status' => 'error',
                'message' => 'Data produk yang akan di-update tidak ditemukan'
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            exit;
        }

        $stmt = db()->prepare(
            'UPDATE produk SET nama = :nama, kategori = :kategori, jumlah = :jumlah, harga = :harga, kondisi = :kondisi WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'nama' => $nama,
            'kategori' => $kategori,
            'jumlah' => $jumlah,
            'harga' => $harga,
            'kondisi' => $kondisi
        ]);

        http_response_code(200);
        echo json_encode([
            'status' => 'success',
            'message' => 'Data produk berhasil diperbarui',
            'data' => [
                'id' => $id,
                'nama' => $nama,
                'kategori' => $kategori,
                'jumlah' => $jumlah,
                'harga' => $harga,
                'kondisi' => $kondisi
            ]
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 5. BLOK PENANGANAN DELETE (Hapus Data Berdasarkan ID - Dilindungi Role)
    if ($method === 'DELETE') {
        requireRole(['admin']);

        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if ($id === false || $id <= 0) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'message' => 'ID produk untuk delete tidak valid'
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            exit;
        }

        $cekStmt = db()->prepare("SELECT id FROM produk WHERE id = :id");
        $cekStmt->execute(['id' => $id]);
        if (!$cekStmt->fetch()) {
            http_response_code(404);
            echo json_encode([
                'status' => 'error',
                'message' => 'Data produk yang akan dihapus tidak ditemukan'
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            exit;
        }

        $stmt = db()->prepare('DELETE FROM produk WHERE id = :id');
        $stmt->execute(['id' => $id]);

        http_response_code(200);
        echo json_encode([
            'status' => 'success',
            'message' => 'Data produk berhasil dihapus'
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Jika method selain GET, POST, PUT, PATCH, DELETE
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'message' => 'Metode HTTP tidak diizinkan.'
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    // Penanganan error 500 generik yang aman (tidak membocorkan detail error ke client)
    error_log('[SIPENSTOK API ERROR] ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Terjadi kesalahan internal pada server.'
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}
