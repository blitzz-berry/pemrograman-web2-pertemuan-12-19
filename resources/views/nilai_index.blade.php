<!-- Latihan P16: panel skenario pengujian kalkulator IP mahasiswa. -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengujian dan Error Handling Nilai Akademik</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 30px; color: #2c3e50; }
        .container { max-width: 850px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px #00000014; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #2c3e50; color: white; }
        a { display: inline-block; padding: 6px 10px; background: #219653; color: white; text-decoration: none; border-radius: 4px; font-size: 13px; margin: 2px; }
        a.debug { background: #8e44ad; }
    </style>
</head>
<body>
    <main class="container">
        <a href="{{ url('/') }}">← Beranda</a>
        <h1>Simulasi Error Handling dan Debugging</h1>
        <p>Pilih mahasiswa untuk mencoba hasil normal, total SKS nol, atau inspeksi data dengan dd().</p>
        <table>
            <thead><tr><th>NIM</th><th>Nama</th><th>Total Mutu</th><th>Total SKS</th><th>Skenario</th></tr></thead>
            <tbody>
                @foreach ($mahasiswa as $nim => $item)
                    <tr>
                        <td>{{ $nim }}</td><td>{{ $item['nama'] }}</td><td>{{ $item['total_mutu'] }}</td><td>{{ $item['total_sks'] }}</td>
                        <td><a href="{{ url('/uji-nilai/hitung/'.$nim) }}">Hitung IP</a><a class="debug" href="{{ url('/uji-nilai/hitung/'.$nim.'?debug=1') }}">Debug dd()</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p><b>Uji 404:</b> <a href="{{ url('/uji-nilai/hitung/99999999') }}">NIM tidak terdaftar</a></p>
    </main>
</body>
</html>
