<?php
declare(strict_types=1);
require_once __DIR__ . '/_boot.php';

$repo = new PesananRepository(db());
$metode = $_SERVER['REQUEST_METHOD'];

if ($metode !== 'POST') { header('Allow: POST'); kirim(405, ['status' => 'error', 'message' => 'Method tidak diizinkan.']); }

$produkId = filter_var($_POST['menu'] ?? null, FILTER_VALIDATE_INT);
$nama = trim((string)($_POST['nama'] ?? ''));
$jumlah = filter_var($_POST['jumlah'] ?? null, FILTER_VALIDATE_INT);
$telepon = preg_replace('/[\s-]/', '', (string)($_POST['telepon'] ?? ''));
$tanggal = (string)($_POST['tanggal'] ?? '');
$bayar = (string)($_POST['pembayaran'] ?? '');

$galat = [];
if ($produkId === false || $produkId < 1) $galat['menu'] = 'Menu tidak valid.';
if (mb_strlen($nama) < 3 || mb_strlen($nama) > 100) $galat['nama'] = 'Nama 3 sampai 100 karakter.';
if ($jumlah === false || $jumlah < 1) $galat['jumlah'] = 'Jumlah minimal 1.';
if (!preg_match('/^(08|\+?628)\d{8,12}$/', $telepon)) $galat['telepon'] = 'Nomor tidak valid.';
$d = DateTime::createFromFormat('Y-m-d', $tanggal);
if (!$d || $d->format('Y-m-d') !== $tanggal || $tanggal < date('Y-m-d')) $galat['tanggal'] = 'Tanggal ambil tidak valid.';
if (!in_array($bayar, ['QRIS', 'Transfer', 'Tunai'], true)) $galat['pembayaran'] = 'Metode pembayaran tidak valid.';
if (!$galat) {
    $stok = $repo->stokProduk($produkId);
    if ($stok === null) $galat['menu'] = 'Menu tidak ditemukan.';
    elseif ($jumlah > $stok) $galat['jumlah'] = "Stok tinggal {$stok} pcs.";
}

$namaBukti = null;
$bukti = $_FILES['bukti'] ?? null;
if ($bayar !== 'Tunai') {
    if (!$bukti || $bukti['error'] !== UPLOAD_ERR_OK) $galat['bukti'] = 'Bukti bayar wajib dilampirkan.';
    elseif ($bukti['size'] > 2 * 1024 * 1024) $galat['bukti'] = 'Ukuran foto maksimal 2 MB.';
    else {
        $tipe = (new finfo(FILEINFO_MIME_TYPE))->file($bukti['tmp_name']);
        $ekstensi = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$tipe] ?? null;
        if (!$ekstensi) $galat['bukti'] = 'Format harus JPG, PNG, atau WebP.';
        else $namaBukti = bin2hex(random_bytes(12)) . '.' . $ekstensi;
    }
}
if ($galat) kirim(422, ['status' => 'error', 'message' => 'Data belum valid.', 'fields' => $galat]);

if ($namaBukti !== null && !move_uploaded_file($bukti['tmp_name'], dirname(__DIR__) . '/storage/bukti/' . $namaBukti)) {
    throw new RuntimeException('Gagal menyimpan bukti bayar');
}
$id = $repo->simpan(['produk_id' => $produkId, 'nama' => $nama, 'telepon' => $telepon, 'jumlah' => $jumlah,
    'tanggal' => $tanggal, 'bayar' => $bayar, 'bukti' => $namaBukti]);
kirim(201, ['status' => 'success', 'kode' => sprintf('BSS-%05d', $id)]);
