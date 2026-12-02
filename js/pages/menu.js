import { pasangLayout } from '../ui/layout.js';
import { ambilProduk } from '../services/produkService.js';
import { buatKartu } from '../ui/kartuProduk.js';

pasangLayout();
const $ = s => document.querySelector(s);
const daftar = $('#daftar'), status = $('#status'), ulang = $('#ulang');
let semua = [];
let kategori = localStorage.getItem('kategoriMenu') ?? 'Semua'; // preferensi non-sensitif

function tampil() {
  const kata = $('#cari').value.trim().toLowerCase();
  const hanyaAda = $('#hanya-ada').checked;
  const hasil = semua.filter(p =>
    (kategori === 'Semua' || p.kategori === kategori) &&
    (!hanyaAda || p.jumlah > 0) &&
    p.nama.toLowerCase().includes(kata));
  daftar.replaceChildren(...hasil.map(buatKartu));
  status.textContent = hasil.length ? '' : 'Tidak ada menu yang cocok. Coba ganti kata kunci atau filter.';
}

function buatFilter() {
  const wadah = $('#kategori');
  wadah.replaceChildren();
  for (const k of ['Semua', ...new Set(semua.map(p => p.kategori))]) {
    const b = Object.assign(document.createElement('button'), { type: 'button', className: 'chip', textContent: k });
    b.setAttribute('aria-pressed', String(k === kategori));
    b.addEventListener('click', () => {
      kategori = k;
      localStorage.setItem('kategoriMenu', k);
      wadah.querySelectorAll('.chip').forEach(c => c.setAttribute('aria-pressed', String(c === b)));
      tampil();
    });
    wadah.append(b, ' ');
  }
}

async function muat() {
  ulang.hidden = true;
  status.textContent = 'Memuat menu...';
  try {
    ({ data: semua } = await ambilProduk());
    buatFilter();
    tampil();
  } catch (err) {
    console.error(err);
    status.textContent = 'Menu belum bisa dimuat.';
    ulang.hidden = false;
  }
}

$('#cari').addEventListener('input', tampil);
$('#hanya-ada').addEventListener('change', tampil);
ulang.addEventListener('click', muat);
muat();
