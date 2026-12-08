<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kriteria SPK - Padi Unggul</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7f2;
            margin: 0;
            padding: 30px;
            color: #26352a;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        h1 {
            color: #245c35;
            margin-bottom: 8px;
        }

        .deskripsi {
            color: #66736a;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e5eae5;
        }

        th {
            background: #e8f2e8;
            color: #245c35;
        }

        .benefit {
            color: #16803c;
            font-weight: bold;
        }

        .cost {
            color: #d97706;
            font-weight: bold;
        }

        .bobot {
            font-weight: bold;
        }

        .total {
            margin-top: 20px;
            padding: 15px;
            background: #e8f2e8;
            border-radius: 8px;
            font-weight: bold;
        }

        .kembali {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background: #245c35;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .kembali:hover {
            background: #194528;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Kriteria Pemilihan Varietas Padi</h1>

    <p class="deskripsi">
        Halaman ini menampilkan kriteria dan bobot yang digunakan
        dalam proses perhitungan metode SAW dan TOPSIS.
    </p>

    <div class="card">

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode</th>
                    <th>Nama Kriteria</th>
                    <th>Bobot</th>
                    <th>Atribut</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($kriteria as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item['kode'] }}</td>
                        <td>{{ $item['nama'] }}</td>
                        <td class="bobot">
                            {{ number_format($item['bobot'] * 100, 0) }}%
                        </td>
                        <td class="{{ strtolower($item['atribut']) }}">
                            {{ $item['atribut'] }}
                        </td>
                        <td>{{ $item['keterangan'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total">
            Total Bobot: {{ number_format(array_sum(array_column($kriteria, 'bobot')) * 100, 0) }}%
        </div>

    </div>

    <a href="{{ route('dashboard') }}" class="kembali">
        ← Kembali ke Dashboard
    </a>

</div>

</body>
</html>