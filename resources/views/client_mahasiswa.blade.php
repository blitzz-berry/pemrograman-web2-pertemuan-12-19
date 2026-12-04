<!doctype html>
<html lang="id">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Client API Mahasiswa</title>
<h1>Portal Konsumen RESTful API Mahasiswa</h1>
<p id="pesan" aria-live="polite"></p>
<form id="form">
    <input name="nim" maxlength="20" placeholder="NIM" required>
    <input name="nama" maxlength="100" placeholder="Nama" required>
    <input name="jurusan" maxlength="100" placeholder="Jurusan" required>
    <input name="ipk" type="number" min="0" max="4" step="0.01" placeholder="IPK" required>
    <button>Simpan ke API</button>
</form>
<table border="1" cellpadding="8">
    <thead><tr><th>NIM</th><th>Nama</th><th>Jurusan</th><th>IPK</th><th>Aksi</th></tr></thead>
    <tbody id="daftar"></tbody>
</table>
<script>
const api = '/api/mahasiswa';
const daftar = document.querySelector('#daftar');
const pesan = document.querySelector('#pesan');
async function muat() {
    const response = await fetch(api, {headers: {Accept: 'application/json'}});
    const result = await response.json();
    daftar.replaceChildren();
    result.data.forEach(mhs => {
        const row = document.createElement('tr');
        [mhs.nim, mhs.nama, mhs.jurusan, mhs.ipk].forEach(value => {
            const cell = document.createElement('td'); cell.textContent = value; row.append(cell);
        });
        const cell = document.createElement('td');
        const button = document.createElement('button'); button.textContent = 'Hapus'; button.onclick = () => hapus(mhs.id);
        cell.append(button); row.append(cell); daftar.append(row);
    });
}
async function hapus(id) {
    const response = await fetch(`${api}/${id}`, {method: 'DELETE', headers: {Accept: 'application/json'}});
    const result = await response.json(); pesan.textContent = result.pesan; await muat();
}
document.querySelector('#form').onsubmit = async event => {
    event.preventDefault();
    const data = Object.fromEntries(new FormData(event.currentTarget));
    data.ipk = Number(data.ipk);
    const response = await fetch(api, {method: 'POST', headers: {'Content-Type': 'application/json', Accept: 'application/json'}, body: JSON.stringify(data)});
    const result = await response.json();
    pesan.textContent = result.pesan + (result.errors ? ' ' + Object.values(result.errors).flat().join(' ') : '');
    if (response.ok) { event.currentTarget.reset(); await muat(); }
};
muat().catch(() => { pesan.textContent = 'Tidak dapat memuat API mahasiswa.'; });
</script>
