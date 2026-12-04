<!-- Pertemuan 15: halaman web client yang memakai API katalog buku. -->
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Katalog API Buku</title><style>body{font:15px Arial;background:#f3f6fa;padding:32px;color:#243247}.card{max-width:900px;margin:auto;background:white;padding:28px;border-radius:12px}.form{display:grid;grid-template-columns:repeat(4,1fr) auto;gap:8px;margin:18px 0}input{min-width:0;padding:10px;border:1px solid #cbd5e1;border-radius:6px}button{padding:9px 12px;border:0;border-radius:6px;background:#155eef;color:white;cursor:pointer}.delete{background:#b42318}table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:11px;border-bottom:1px solid #e5eaf0}th{background:#26384f;color:white}.msg{padding:10px;border-radius:6px;margin:12px 0}.ok{background:#dcfae6}.bad{background:#fee4e2}.error{color:#b42318} @media(max-width:760px){.form{grid-template-columns:1fr 1fr}}</style></head><body><main class="card"><a href="{{ url('/perpus/dashboard') }}">← Dashboard</a><h1>Katalog Buku E-Perpustakaan</h1><p>Data ditampilkan dan dikelola melalui endpoint RESTful API <code>/api/buku</code>.</p><div id="pesan" aria-live="polite"></div>
<form id="formBuku" class="form"><input name="kode_buku" placeholder="Kode buku" required><input name="judul_buku" placeholder="Judul buku" required><input name="penulis" placeholder="Penulis" required><input name="stok" type="number" min="0" placeholder="Stok" required><button type="submit">Tambah buku</button></form>
<table><thead><tr><th>Kode</th><th>Judul Buku</th><th>Penulis</th><th>Stok</th><th>Aksi</th></tr></thead><tbody id="daftarBuku"><tr><td colspan="5">Memuat data...</td></tr></tbody></table></main>
<script>
const apiUrl = '/api/buku';
const body = document.getElementById('daftarBuku');
function pesan(text, ok) { const box=document.getElementById('pesan'); box.className='msg '+(ok?'ok':'bad'); box.textContent=text; }
async function muatBuku() {
    body.replaceChildren();
    try {
        const response=await fetch(apiUrl,{headers:{Accept:'application/json'}}); const result=await response.json();
        if (!response.ok) throw new Error(result.pesan || 'Gagal memuat katalog.');
        if (!result.data.length) { body.innerHTML='<tr><td colspan="5">Belum ada buku.</td></tr>'; return; }
        result.data.forEach(buku => {
            const row=document.createElement('tr');
            [buku.kode_buku,buku.judul_buku,buku.penulis,buku.stok].forEach(value=>{const cell=document.createElement('td');cell.textContent=value;row.append(cell);});
            const cell=document.createElement('td'); const button=document.createElement('button');button.className='delete';button.textContent='Hapus';button.dataset.id=buku.id;cell.append(button);row.append(cell);body.append(row);
        });
    } catch (error) { body.innerHTML='<tr><td colspan="5">Gagal memuat katalog API.</td></tr>'; pesan(error.message,false); }
}
document.getElementById('formBuku').addEventListener('submit', async event => {
    event.preventDefault(); const form=event.currentTarget; const payload=Object.fromEntries(new FormData(form)); payload.stok=Number(payload.stok);
    try { const response=await fetch(apiUrl,{method:'POST',headers:{'Content-Type':'application/json',Accept:'application/json'},body:JSON.stringify(payload)});const result=await response.json();
        pesan(result.pesan+(result.errors?' '+Object.values(result.errors).flat().join(' '):''),response.ok); if(response.ok){form.reset();await muatBuku();}
    } catch { pesan('Tidak dapat terhubung ke API buku.',false); }
});
body.addEventListener('click',async event=>{const button=event.target.closest('button[data-id]');if(!button)return;
    try{const response=await fetch(`${apiUrl}/${button.dataset.id}`,{method:'DELETE',headers:{Accept:'application/json'}});const result=await response.json();pesan(result.pesan,response.ok);if(response.ok)await muatBuku();}
    catch{pesan('Tidak dapat menghapus buku dari API.',false);}
});
muatBuku();
</script></body></html>
