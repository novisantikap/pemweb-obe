// Layer service untuk pesanan: kirim dari pembeli, baca dari admin.
async function baca(res) {
  const data = await res.json().catch(() => ({}));
  if (!res.ok) {
    const rinci = data.fields ? ' ' + Object.values(data.fields).join(' ') : '';
    const err = new Error((data.message ?? `Gagal (HTTP ${res.status})`) + rinci);
    err.status = res.status;
    throw err;
  }
  return data;
}
export const kirimPesanan = formData => fetch('api/pesanan.php', { method: 'POST', body: formData }).then(baca);
export const daftarPesanan = () => fetch('api/pesanan.php', { headers: { Accept: 'application/json' } }).then(baca).then(b => b.data);
