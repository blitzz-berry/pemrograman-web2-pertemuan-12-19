<!-- Pertemuan 16: halaman 404 dipakai latihan kalkulator dan tugas proyek. -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 - Halaman Tidak Ditemukan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; text-align: center; padding: 80px 20px; color: #333; }
        .card { max-width: 500px; margin: auto; background: white; padding: 35px; border-radius: 12px; box-shadow: 0 4px 15px #00000014; border-top: 5px solid #e74c3c; }
        h1 { font-size: 64px; margin: 0; color: #e74c3c; }
        h3 { color: #2c3e50; }
        p { color: #666; line-height: 1.6; }
        .detail { background: #fdf2e9; color: #a84300; padding: 10px; border-radius: 6px; overflow-wrap: anywhere; }
        a { display: inline-block; margin-top: 15px; padding: 10px 20px; background: #2c3e50; color: white; text-decoration: none; border-radius: 6px; }
    </style>
</head>
<body>
    <main class="card">
        <h1>404</h1>
        <h3>Halaman atau data tidak ditemukan</h3>
        @if ($exception->getMessage())
            <p class="detail">{{ $exception->getMessage() }}</p>
        @else
            <p>Alamat yang kamu tuju tidak tersedia.</p>
        @endif
        <a href="{{ url('/uji-nilai') }}">Kembali ke Kalkulator IP</a>
    </main>
</body>
</html>
