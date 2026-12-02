USE pemweb_obe;
CREATE TABLE IF NOT EXISTS pesanan (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  produk_id BIGINT UNSIGNED NOT NULL,
  nama_pembeli VARCHAR(100) NOT NULL,
  telepon VARCHAR(20) NOT NULL,
  jumlah INT UNSIGNED NOT NULL,
  tanggal_ambil DATE NOT NULL,
  metode_bayar ENUM('QRIS','Transfer','Tunai') NOT NULL,
  bukti_bayar VARCHAR(80) NULL,
  status ENUM('Baru','Dikonfirmasi','Selesai','Dibatalkan') NOT NULL DEFAULT 'Baru',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_pesanan_status (status),
  CONSTRAINT fk_pesanan_produk FOREIGN KEY (produk_id) REFERENCES produk(id)
);
