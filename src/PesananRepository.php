<?php
declare(strict_types=1);

// Layer akses data untuk pesanan. Semua query terparameterisasi.
final class PesananRepository {
    public function __construct(private PDO $pdo) {}

    public function stokProduk(int $id): ?int {
        $s = $this->pdo->prepare('SELECT jumlah FROM produk WHERE id = :id');
        $s->execute(['id' => $id]);
        $v = $s->fetchColumn();
        return $v === false ? null : (int)$v;
    }

    public function simpan(array $d): int {
        $s = $this->pdo->prepare(
            'INSERT INTO pesanan (produk_id, nama_pembeli, telepon, jumlah, tanggal_ambil, metode_bayar, bukti_bayar)
             VALUES (:produk_id, :nama, :telepon, :jumlah, :tanggal, :bayar, :bukti)'
        );
        $s->execute($d);
        return (int)$this->pdo->lastInsertId();
    }

    public function semua(): array {
        return $this->pdo->query(
            'SELECT p.id, pr.nama AS menu, p.nama_pembeli, p.telepon, p.jumlah, p.tanggal_ambil,
                    p.metode_bayar, (p.bukti_bayar IS NOT NULL) AS ada_bukti, p.status, p.created_at
             FROM pesanan p JOIN produk pr ON pr.id = p.produk_id ORDER BY p.id DESC LIMIT 100'
        )->fetchAll();
    }

    public function namaBukti(int $id): ?string {
        $s = $this->pdo->prepare('SELECT bukti_bayar FROM pesanan WHERE id = :id');
        $s->execute(['id' => $id]);
        $v = $s->fetchColumn();
        return $v ? (string)$v : null;
    }
}
