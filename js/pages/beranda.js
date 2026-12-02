import { pasangLayout } from '../ui/layout.js';
import { ambilProduk } from '../services/produkService.js';

pasangLayout();
const papan = document.querySelector('#papan');
const status = document.querySelector('#status');

const { data, sumber } = await ambilProduk();
status.textContent = sumber === 'server' ? 'Data langsung dari server.' : 'Server belum terhubung, menampilkan data contoh.';
for (const p of data) {
  const li = document.createElement('li');
  const nama = Object.assign(document.createElement('span'), { textContent: p.nama });
  const titik = Object.assign(document.createElement('span'), { className: 'dots' });
  const n = Object.assign(document.createElement('span'), { className: 'n', textContent: p.jumlah > 0 ? `${p.jumlah} pcs` : 'habis' });
  li.append(nama, titik, n);
  papan.append(li);
}
