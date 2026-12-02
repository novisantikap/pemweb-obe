export const rupiah = n => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(n);
export const hariIni = () => new Date().toLocaleDateString('sv-SE'); // yyyy-mm-dd, zona waktu lokal
