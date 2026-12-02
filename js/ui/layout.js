// Layer tampilan bersama: header dan footer dipasang sekali untuk semua halaman.
const MENU = [
  ['index.html', 'Beranda', 'index'], ['menu.html', 'Menu dan stok', 'menu'],
  ['cabang.html', 'Cabang', 'cabang'], ['sosmed.html', 'Sosial media', 'sosmed'],
  ['faq.html', 'FAQ', 'faq'], ['pesan.html', 'Pesan', 'pesan']
];

function el(tag, attrs = {}, ...anak) {
  const n = document.createElement(tag);
  for (const [k, v] of Object.entries(attrs)) n.setAttribute(k, v);
  n.append(...anak);
  return n;
}

export function pasangLayout() {
  const aktif = document.body.dataset.page;
  const skip = el('a', { class: 'skip', href: '#main' }, 'Lewati ke konten');
  const logo = el('img', { src: 'logo bss.png', alt: '', width: '40', height: '40' });
  logo.onerror = () => logo.remove();
  const daftar = el('ul', { class: 'nav' });
  for (const [href, teks, kode] of MENU) {
    const a = el('a', { href }, teks);
    if (kode === aktif) a.setAttribute('aria-current', 'page');
    if (kode === 'pesan') a.className = 'cta';
    daftar.append(el('li', {}, a));
  }
  const bar = el('header', { class: 'top' }, el('div', { class: 'wrap' },
    el('a', { class: 'brand', href: 'index.html' }, logo, 'Bakpao Suka-Suka'),
    el('nav', { 'aria-label': 'Navigasi utama' }, daftar)));
  document.querySelector('#site-header')?.replaceWith(skip, bar);
  document.querySelector('#site-footer')?.replaceWith(el('footer', {}, el('div', { class: 'wrap' },
    el('p', {}, 'Bakpao Suka-Suka, Kampung 4 Tarakan. Stok didata harian oleh admin.'),
    el('p', {}, '\u00a9 2026 SIPENSTOK UMKM'))));
}
