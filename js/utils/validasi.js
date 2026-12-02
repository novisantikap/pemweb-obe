// Aturan validasi form pesan. Server tetap wajib mengecek ulang nanti.
const BATAS_BUKTI = 2 * 1024 * 1024;
const TIPE_BUKTI = ['image/jpeg', 'image/png', 'image/webp'];

export function validasiPesanan(f, produk, hariIni) {
  const e = {};
  const nama = String(f.get('nama') ?? '').trim();
  const jumlah = Number(f.get('jumlah'));
  const telepon = String(f.get('telepon') ?? '').replace(/[\s-]/g, '');
  const tanggal = String(f.get('tanggal') ?? '');
  const bayar = String(f.get('pembayaran') ?? '');
  const bukti = f.get('bukti');

  if (nama.length < 3) e.nama = 'Nama minimal 3 karakter.';
  if (!produk) e.menu = 'Pilih salah satu menu.';
  if (!Number.isInteger(jumlah) || jumlah < 1) e.jumlah = 'Jumlah harus bilangan bulat, minimal 1.';
  else if (produk && jumlah > produk.jumlah) e.jumlah = `Stok tinggal ${produk.jumlah} pcs.`;
  if (!/^(08|\+?628)\d{8,12}$/.test(telepon)) e.telepon = 'Nomor tidak valid. Contoh: 081234567890.';
  if (!tanggal) e.tanggal = 'Tanggal ambil harus diisi.';
  else if (tanggal < hariIni) e.tanggal = 'Tanggal ambil tidak boleh sudah lewat.';
  if (!['QRIS', 'Transfer', 'Tunai'].includes(bayar)) e.pembayaran = 'Pilih metode pembayaran.';
  if (bayar !== 'Tunai') {
    if (!(bukti instanceof File) || bukti.size === 0) e.bukti = 'Lampirkan foto bukti bayar.';
    else if (!TIPE_BUKTI.includes(bukti.type)) e.bukti = 'Format harus JPG, PNG, atau WebP.';
    else if (bukti.size > BATAS_BUKTI) e.bukti = 'Ukuran foto maksimal 2 MB.';
  }
  return e;
}
