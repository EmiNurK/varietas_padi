<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PADI UNGGUL | Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7f2;
            color: #26352b;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #174d35;
            color: white;
            position: fixed;
            padding: 30px 20px;
        }

        .logo {
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .logo span {
            color: #b8df83;
        }

        .subtitle {
            font-size: 12px;
            color: #c7d9cc;
            margin-bottom: 40px;
        }

        .menu-title {
            font-size: 11px;
            color: #a9c6b3;
            margin: 25px 0 12px;
            text-transform: uppercase;
        }

        .menu a {
            display: block;
            padding: 13px 15px;
            margin-bottom: 8px;
            color: #e3eee6;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
        }

        .menu a.active,
        .menu a:hover {
            background: #2e704d;
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 30px 40px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .topbar h2 {
            font-size: 24px;
            color: #174d35;
        }

        .topbar p {
            font-size: 13px;
            color: #78857b;
            margin-top: 7px;
        }

        .admin {
            background: white;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 13px;
            box-shadow: 0 2px 10px #00000008;
        }

        .welcome {
            background: linear-gradient(120deg, #1b593b, #398653);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .welcome h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .welcome p {
            font-size: 14px;
            line-height: 1.7;
            color: #e0eee3;
            max-width: 650px;
        }

        .section-title {
            font-size: 18px;
            margin-bottom: 18px;
            color: #244a32;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000008;
        }

        .card p {
            color: #78857b;
            font-size: 13px;
            margin-bottom: 13px;
        }

        .card h2 {
            font-size: 28px;
            color: #1b593b;
        }

        .card small {
            color: #8b968d;
            font-size: 12px;
        }

        .table-container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000008;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 13px;
        }

        th {
            background: #edf5ed;
            color: #315b3e;
            text-align: left;
            padding: 14px;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #edf0ed;
        }

        tr:hover {
            background: #f8fbf7;
        }

        .badge {
            background: #e4f3e6;
            color: #287244;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            color: #929c94;
            font-size: 12px;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                padding: 25px;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .topbar {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">🌾 PADI <span>UNGGUL</span></div>
        <div class="subtitle">Sistem Pendukung Keputusan</div>

        <div class="menu-title">Menu Utama</div>

        <nav class="menu">
            <a href="/" class="active">▦ Dashboard</a>
            <a href="{{ route('varietas.index') }}">▤ Data Varietas</a>
            <a href="{{ route('kriteria.index') }}">Kriteria</a>
            <a href="{{ route('saw.index') }}">Perhitungan SAW</a>
            <a href="{{ route('topsis.index') }}">Perhitungan TOPSIS</a>
                <a href="{{ route('perbandingan.index') }}">Perbandingan SAW dan TOPSIS</a>
        </nav>

        <div class="menu-title">Analisis SPK</div>

        <nav class="menu">
        <a href="{{ route('saw.index') }}">▥ Metode SAW</a>
        <a href="{{ route('topsis.index') }}">▥ Metode TOPSIS</a>
        <a href="{{ route('perbandingan.index') }}">⇄ Perbandingan</a>
        <a href="{{ route('sensitivitas.index') }}">◷ Analisis Sensitivitas</a>
    </nav>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <div class="topbar">
            <div>
                <h2>Dashboard</h2>
                <p>Ringkasan sistem pemilihan varietas padi unggul</p>
            </div>

            <div class="admin">
                🌱 Sistem Informasi Padi Unggul
            </div>
        </div>

        <!-- WELCOME -->
        <section class="welcome">
            <h2>Selamat Datang di PADI UNGGUL 🌾</h2>

            <p>
                Sistem Pendukung Keputusan untuk membantu proses
                pemilihan varietas padi unggul berdasarkan beberapa
                kriteria menggunakan metode SAW dan TOPSIS.
            </p>
        </section>

        <!-- STATISTIK -->
        <h3 class="section-title">Ringkasan Data</h3>

        <section class="cards">

            <div class="card">
                <p>Total Varietas Padi</p>
                <h2>{{ $totalVarietas }}</h2>
                <small>Data varietas terdaftar</small>
            </div>

            <div class="card">
                <p>Jenis Ekosistem</p>
                <h2>{{ $totalEkosistem }}</h2>
                <small>Kelompok ekosistem padi</small>
            </div>

            <div class="card">
                <p>Rata-rata Hasil</p>
                <h2>{{ number_format($rataRataHasil, 2, ',', '.') }}</h2>
                <small>Ton per hektare (t/ha GKG)</small>
            </div>

        </section>

        <div class="card">
    <h3>Jumlah Varietas Berdasarkan Ekosistem</h3>

    <div style="height: 350px;">
        <canvas id="grafikEkosistem"></canvas>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const dataEkosistem = @json($jumlahPerEkosistem);

    const labelEkosistem = dataEkosistem.map(item => item.ekosistem);
    const jumlahVarietas = dataEkosistem.map(item => item.total);

    const ctx = document.getElementById('grafikEkosistem');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labelEkosistem,
            datasets: [{
                label: 'Jumlah Varietas',
                data: jumlahVarietas,
                backgroundColor: [
                    '#2E7D32',
                    '#66BB6A',
                    '#A5D6A7',
                    '#C8E6C9'
                ],
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script>
<div class="card" style="margin-top: 25px;">
    <h3>Perbandingan 10 Varietas Terbaik (SAW dan TOPSIS)</h3>
    <div style="height: 400px;">
        <canvas id="grafikPerbandingan"></canvas>
    </div>
</div>
<script>
    const dataPerbandingan = @json($grafikPerbandingan);

    const labelPerbandingan = dataPerbandingan.map(item => item.nama_varietas);
    const nilaiSAW = dataPerbandingan.map(item => Number(item.nilai_saw));
    const nilaiTOPSIS = dataPerbandingan.map(item => Number(item.nilai_topsis));

    const ctxPerbandingan = document.getElementById('grafikPerbandingan');

    new Chart(ctxPerbandingan, {
        type: 'bar',
        data: {
            labels: labelPerbandingan,
            datasets: [
                {
                    label: 'SAW',
                    data: nilaiSAW,
                    backgroundColor: '#2E7D32',
                    borderRadius: 5
                },
                {
                    label: 'TOPSIS',
                    data: nilaiTOPSIS,
                    backgroundColor: '#66BB6A',
                    borderRadius: 5
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 1
                }
            }
        }
    });
</script>
        <!-- TABEL VARIETAS -->
        <section class="table-container">

            <h3 class="section-title">Varietas Terbaru</h3>

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Nama Varietas</th>
                        <th>Ekosistem</th>
                        <th>Tahun Dilepas</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($varietasTerbaru as $index => $varietas)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $varietas->kode }}</td>
                            <td>{{ $varietas->nama_varietas }}</td>
                            <td>
                                <span class="badge">
                                    {{ $varietas->ekosistem }}
                                </span>
                            </td>
                            <td>{{ $varietas->tahun_dilepas ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Belum ada data varietas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </section>

        <div class="footer">
            © 2026 PADI UNGGUL | Sistem Pendukung Keputusan Pemilihan Varietas Padi
        </div>

    </main>

</body>
</html>