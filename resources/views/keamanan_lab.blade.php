<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Lab Keamanan Web</title><style>
body{font:15px Arial,sans-serif;margin:24px;color:#263238}main{max-width:1050px;margin:auto}section{margin:24px 0}input,textarea,select,button{font:inherit;padding:8px}textarea{display:block;width:min(100%,600px);margin:8px 0}table{border-collapse:collapse;width:100%}th,td{border:1px solid #aeb8bf;padding:8px;text-align:left}.message{padding:10px;background:#edf7ed}
</style></head><body><main><h1>Laboratorium Keamanan Web</h1>
<section><h2>Pencarian Anggota (Eloquent Binding)</h2><form method="get"><label>Cari <input name="q" value="{{ $keyword }}"></label><label>Urutkan <select name="sort"><option value="kode_anggota" @selected($sort==='kode_anggota')>Kode</option><option value="nama" @selected($sort==='nama')>Nama</option></select></label><button>Cari</button></form>
<table><thead><tr><th>Kode</th><th>Nama</th><th>Email</th></tr></thead><tbody>@forelse($anggota as $a)<tr><td>{{ $a->kode_anggota }}</td><td>{{ $a->nama }}</td><td>{{ $a->email }}</td></tr>@empty<tr><td colspan="3">Data tidak ditemukan.</td></tr>@endforelse</tbody></table></section>
<section><h2>Papan Komentar (Blade escaping)</h2>@if(session('sukses'))<p class="message">{{ session('sukses') }}</p>@endif
@if($errors->any())<ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
<form method="post" action="{{ url('/lab-keamanan/komentar') }}">@csrf<label>Pengirim <input name="pengirim" maxlength="60" value="{{ old('pengirim') }}" required></label><textarea name="isi_komentar" maxlength="300" required>{{ old('isi_komentar') }}</textarea><button>Kirim komentar</button></form>
@foreach($komentar as $k)<article><strong>{{ $k->pengirim }}</strong><p>{{ $k->isi_komentar }}</p></article>@endforeach</section>
</main></body></html>
