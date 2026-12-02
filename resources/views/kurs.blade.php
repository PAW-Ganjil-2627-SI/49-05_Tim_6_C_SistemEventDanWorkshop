<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Kurs Mata Uang - Tiket & Kategori</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 0; }
        .navbar { background-color: #0d6efd; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; text-decoration: none; background: rgba(255,255,255,0.2); padding: 8px 14px; border-radius: 5px; font-size: 14px; margin-left: 8px; }
        .container { max-width: 700px; margin: 40px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        h1 { margin-top: 0; color: #212529; font-size: 24px; }
        .info-box { background: #e7f1ff; border-left: 4px solid #0d6efd; padding: 15px; border-radius: 6px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #dee2e6; padding: 12px; text-align: left; }
        th { background-color: #0d6efd; color: white; }
    </style>
</head>
<body>
    <div class="navbar">
        <strong>Sistem Pengelolaan Event & Workshop - Tiket & Kategori</strong>
        <div>
            <a href="/daftar-speaker">Modul Speaker</a>
            <a href="/tiket">Kembali ke Daftar Tiket</a>
        </div>
    </div>

    <div class="container">
        <h1>Informasi Kurs Mata Uang (Referensi Harga Tiket)</h1>

        <div class="info-box">
            <p style="margin: 0 0 8px 0;"><strong>Mata Uang Asal:</strong> 1 {{ $base }}</p>
            <p style="margin: 0 0 8px 0;"><strong>Nilai Tukar Rupiah:</strong> Rp {{ number_format($kursIdr, 0, ',', '.') }}</p>
            <p style="margin: 0;"><strong>Tanggal Pembaruan Kurs:</strong> {{ $tanggal }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Mata Uang Asal</th>
                    <th>Mata Uang Tujuan</th>
                    <th>Nilai Kurs</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rates as $kode => $nilai)
                    <tr>
                        <td>1 {{ $base }}</td>
                        <td>{{ $kode }}</td>
                        <td>Rp {{ number_format($nilai, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>