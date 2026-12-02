import { rupiah } from '../utils/format.js';

export function buatKartu(p) {
  const gambar = document.createElement('img');
  if (p.gambar) { gambar.src = p.gambar; gambar.alt = p.nama; gambar.loading = 'lazy'; gambar.onerror = () => gambar.removeAttribute('src'); }
  const judul = Object.assign(document.createElement('h3'), { textContent: p.nama });
  const info = Object.assign(document.createElement('span'), { textContent: p.kategori });
  const harga = Object.assign(document.createElement('span'), { className: 'harga', textContent: rupiah(p.harga) });
  const stok = Object.assign(document.createElement('span'), {
    className: `st st-${p.status.kode}`,
    textContent: p.jumlah > 0 ? `${p.status.label}, sisa ${p.jumlah} pcs` : p.status.label
  });
  const aksi = document.createElement('a');
  aksi.className = 'btn';
  aksi.href = `pesan.html?menu=${encodeURIComponent(p.id)}`;
  aksi.textContent = 'Minta simpankan';
  if (p.jumlah <= 0) { aksi.removeAttribute('href'); aksi.setAttribute('aria-disabled', 'true'); aksi.textContent = 'Stok habis'; }
  const isi = document.createElement('div');
  isi.append(judul, info, harga, stok, aksi);
  const kartu = document.createElement('article');
  kartu.className = 'kartu';
  kartu.append(gambar, isi);
  return kartu;
}
