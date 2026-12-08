<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perbandingan SAW dan TOPSIS</title>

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
            max-width: 1300px;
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

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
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

        .selisih {
            font-weight: bold;
            color: #b7791f;
            text-align: center;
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
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Perbandingan Metode SAW dan TOPSIS</h1>
        <p>Sistem Pendukung Keputusan Pemilihan Varietas Padi Unggul</p>
    </div>

    <a href="{{ route('dashboard') }}" class="btn">
        Kembali ke Dashboard
    </a>

    <div class="card">
        <h3>Hasil Perbandingan Peringkat</h3>

        <p style="margin-bottom: 18px; color: #718071;">
            Tabel berikut menampilkan perbandingan nilai preferensi dan peringkat
            108 varietas padi berdasarkan metode SAW dan TOPSIS.
        </p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Nama Varietas</th>
                        <th>Ekosistem</th>
                        <th>Nilai SAW</th>
                        <th>Peringkat SAW</th>
                        <th>Nilai TOPSIS</th>
                        <th>Peringkat TOPSIS</th>
                        <th>Selisih Peringkat</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($hasilPerbandingan as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->kode }}</td>
                        <td>{{ $item->nama_varietas }}</td>

                        <td>
                            <span class="badge">
                                {{ $item->ekosistem }}
                            </span>
                        </td>

                        <td class="nilai">
                            {{ number_format($item->nilai_saw, 4) }}
                        </td>

                        <td class="peringkat">
                            {{ $item->peringkat_saw }}
                        </td>

                        <td class="nilai">
                            {{ number_format($item->nilai_topsis, 4) }}
                        </td>

                        <td class="peringkat">
                            {{ $item->peringkat_topsis }}
                        </td>

                        <td class="selisih">
                            {{ $item->selisih_peringkat }}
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