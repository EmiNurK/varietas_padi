<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perhitungan TOPSIS - SPK Padi Unggul</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7f2;
            padding: 30px;
            color: #263b2b;
        }

        .container {
            max-width: 1250px;
            margin: auto;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 26px;
            margin-bottom: 8px;
        }

        .header p {
            color: #718071;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .card h3 {
            margin-bottom: 15px;
        }

        .bobot {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .bobot-item {
            background: #edf5eb;
            padding: 18px;
            border-radius: 10px;
        }

        .bobot-item span {
            display: block;
            color: #718071;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .bobot-item strong {
            font-size: 23px;
            color: #24743c;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        th {
            background: #e9f2e8;
            color: #285b34;
            padding: 13px;
            text-align: left;
            font-size: 13px;
        }

        td {
            padding: 13px;
            border-bottom: 1px solid #edf0ed;
            font-size: 13px;
        }

        tr:hover {
            background: #f8fbf7;
        }

        .peringkat {
            font-weight: bold;
            color: #24743c;
            text-align: center;
        }

        .nilai {
            font-weight: bold;
            color: #24743c;
        }

        .badge {
            background: #e7f4e8;
            color: #24743c;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            background: #24743c;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .btn:hover {
            background: #195b2d;
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }

            .bobot {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Hasil Perhitungan Metode TOPSIS</h1>
        <p>Sistem Pendukung Keputusan Pemilihan Varietas Padi Unggul</p>
    </div>

    <a href="{{ route('dashboard') }}" class="btn">
        Kembali ke Dashboard
    </a>

    <div class="card">
        <h3>Bobot Kriteria</h3>

        <div class="bobot">
            <div class="bobot-item">
                <span>C1 - Potensi Hasil</span>
                <strong>30%</strong>
            </div>

            <div class="bobot-item">
                <span>C2 - Rata-rata Hasil</span>
                <strong>35%</strong>
            </div>

            <div class="bobot-item">
                <span>C3 - Umur Tanaman</span>
                <strong>20%</strong>
            </div>

            <div class="bobot-item">
                <span>C4 - Tinggi Tanaman</span>
                <strong>15%</strong>
            </div>
        </div>
    </div>

    <div class="card">
        <h3>Hasil Perankingan TOPSIS</h3>

        <p style="margin-bottom: 18px; color: #718071;">
            Berikut hasil perhitungan nilai preferensi TOPSIS dari seluruh alternatif varietas padi.
        </p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Nama Varietas</th>
                        <th>Ekosistem</th>
                        <th>Potensi Hasil</th>
                        <th>Rata-rata Hasil</th>
                        <th>Umur</th>
                        <th>Tinggi</th>
                        <th>Nilai TOPSIS</th>
                        <th>Peringkat</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($hasilTOPSIS as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->kode }}</td>
                        <td>{{ $item->nama_varietas }}</td>
                        <td>
                            <span class="badge">{{ $item->ekosistem }}</span>
                        </td>
                        <td>{{ $item->potensi_hasil }}</td>
                        <td>{{ $item->rata_rata_hasil }}</td>
                        <td>{{ $item->umur_tanaman }}</td>
                        <td>{{ $item->tinggi_tanaman }}</td>
                        <td class="nilai">
                            {{ number_format($item->nilai_topsis, 4) }}
                        </td>
                        <td class="peringkat">
                            {{ $item->peringkat }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>