import { pasangLayout } from '../ui/layout.js';
import { ambilProduk } from '../services/produkService.js';
import { kirimPesanan } from '../services/pesananService.js';
import { validasiPesanan } from '../utils/validasi.js';
import { rupiah, hariIni } from '../utils/format.js';
import { WA_ADMIN, PEMBAYARAN } from '../data/produk.js';

pasangLayout();
const form = document.querySelector('#form');
const status = document.querySelector('#status');
const pilihMenu = document.querySelector('#menu');
const blokBukti = document.querySelector('#blok-bukti');

document.querySelector('#tanggal').min = hariIni();

const { data: produk } = await ambilProduk();
pilihMenu.replaceChildren(new Option('Pilih menu', ''));
for (const p of produk) {
  const o = new Option(`${p.nama} - ${rupiah(p.harga)} (${p.jumlah > 0 ? 'sisa ' + p.jumlah : 'habis'})`, p.id);
  o.disabled = p.jumlah <= 0;
  pilihMenu.append(o);
}
const awal = new URLSearchParams(location.search).get('menu');
if (awal && produk.some(p => String(p.id) === awal && p.jumlah > 0)) pilihMenu.value = awal;

// Bukti bayar hanya relevan kalau tidak bayar tunai.
const atur = () => { blokBukti.hidden = form.pembayaran.value === 'Tunai'; };
form.pembayaran.addEventListener('change', atur);
atur();

const infoBayar = document.querySelector('#info-bayar');
const qris = document.querySelector('#qris');
const preview = document.querySelector('#preview');
qris.onerror = () => { qris.hidden = true; };

function segarkanBayar() {
  const p = produk.find(x => String(x.id) === form.menu.value);
  const jumlah = Number(form.jumlah.value) || 0;
  const cara = form.pembayaran.value;
  infoBayar.querySelector('#total').textContent = p && jumlah > 0 ? rupiah(p.harga * jumlah) : '-';
  infoBayar.querySelector('#cara').textContent =
    cara === 'Tunai' ? 'Bayar tunai saat mengambil pesanan di booth.'
    : cara === 'QRIS' ? 'Scan QRIS di bawah, lalu unggah foto bukti pembayarannya.'
    : `Transfer ke ${PEMBAYARAN.rekening}, lalu unggah foto bukti transfer.`;
  qris.src = PEMBAYARAN.qris;
  qris.hidden = cara !== 'QRIS';
}
for (const ev of ['change', 'input']) {
  form.menu.addEventListener(ev, segarkanBayar);
  form.jumlah.addEventListener(ev, segarkanBayar);
}
form.pembayaran.addEventListener('change', segarkanBayar);
segarkanBayar();

let urlPratinjau = null;
form.bukti.addEventListener('change', () => {
  if (urlPratinjau) URL.revokeObjectURL(urlPratinjau);
  const berkas = form.bukti.files[0];
  urlPratinjau = berkas && berkas.type.startsWith('image/') ? URL.createObjectURL(berkas) : null;
  preview.hidden = !urlPratinjau;
  if (urlPratinjau) preview.src = urlPratinjau;
});

form.addEventListener('submit', async e => {
  e.preventDefault();
  const f = new FormData(form);
  const dipilih = produk.find(p => String(p.id) === f.get('menu'));
  const galat = validasiPesanan(f, dipilih, hariIni());

  form.querySelectorAll('.err').forEach(s => { s.textContent = ''; });
  form.querySelectorAll('[aria-invalid]').forEach(x => x.removeAttribute('aria-invalid'));
  const kunci = Object.keys(galat);
  if (kunci.length) {
    for (const k of kunci) {
      document.querySelector(`#e-${k}`).textContent = galat[k];
      form.elements[k]?.setAttribute('aria-invalid', 'true');
    }
    form.elements[kunci[0]].focus();
    status.textContent = 'Ada isian yang perlu dibenahi.';
    return;
  }

  const total = dipilih.harga * Number(f.get('jumlah'));
  const bayar = f.get('pembayaran');
  const tombol = form.querySelector('button[type=submit]');
  tombol.disabled = true;
  status.textContent = 'Mengirim pesanan...';
  try {
    const hasil = await kirimPesanan(f);
    const baris = [
      'Halo admin Bakpao Suka-Suka, saya baru kirim pesanan lewat situs.',
      `Kode pesanan: ${hasil.kode}`,
      `Nama: ${f.get('nama').trim()}`,
      `Menu: ${dipilih.nama} x ${f.get('jumlah')} pcs`,
      `Total: ${rupiah(total)}`,
      `Tanggal ambil: ${f.get('tanggal')}`,
      `Pembayaran: ${bayar === 'Tunai' ? 'Tunai saat ambil' : bayar + ' (bukti sudah saya unggah)'}`
    ];
    window.open(`https://wa.me/${WA_ADMIN}?text=${encodeURIComponent(baris.join('\n'))}`, '_blank', 'noopener');
    status.textContent = `Pesanan ${hasil.kode} tersimpan. WhatsApp dibuka untuk konfirmasi.`;
    form.reset();
    atur();
    segarkanBayar();
    preview.hidden = true;
  } catch (err) {
    status.textContent = err.message;
  } finally {
    tombol.disabled = false;
  }
});
