// Layer service: satu-satunya tempat yang tahu dari mana data produk berasal.
import { PRODUK_LOKAL, GAMBAR } from '../data/produk.js';

export function statusStok(jumlah) {
  if (jumlah <= 0) return { kode: 'out', label: 'Habis' };
  if (jumlah <= 5) return { kode: 'low', label: 'Hampir habis' };
  return { kode: 'ok', label: 'Masih ada' };
}

function rapikan(p) {
  const jumlah = Number(p.jumlah) || 0;
  return {
    id: Number(p.id),
    nama: String(p.nama),
    kategori: String(p.kategori),
    jumlah,
    harga: Number(p.harga) || 0,
    gambar: p.gambar ?? GAMBAR[p.nama] ?? null,
    status: statusStok(jumlah)
  };
}

export async function ambilProduk() {
  try {
    const res = await fetch('api/produk.php', { headers: { Accept: 'application/json' } });
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    const body = await res.json();
    if (!Array.isArray(body.data)) throw new Error('Format respons tidak dikenali');
    return { data: body.data.map(rapikan), sumber: 'server' };
  } catch (err) {
    console.warn('API produk gagal, pakai data lokal:', err.message);
    return { data: PRODUK_LOKAL.map(rapikan), sumber: 'lokal' };
  }
}
