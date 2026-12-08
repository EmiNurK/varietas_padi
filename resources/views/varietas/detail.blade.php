<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Varietas | PADI UNGGUL</title>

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
            margin-bottom: 30px;
        }

        .topbar h2 {
            color: #174d35;
            font-size: 24px;
        }

        .topbar p {
            color: #78857b;
            font-size: 13px;
            margin-top: 7px;
        }

        .admin {
            background: white;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 13px;
        }

        .back-button {
            display: inline-block;
            margin-bottom: 22px;
            padding: 10px 16px;
            background: #e4eee5;
            color: #245d39;
            text-decoration: none;
            border-radius: 7px;
            font-size: 13px;
        }

        .back-button:hover {
            background: #d5e6d7;
        }

        .detail-header {
            background: linear-gradient(120deg, #1b593b, #398653);
            color: white;
            padding: 30px;
            border-radius: 14px;
            margin-bottom: 25px;
        }

        .detail-header small {
            color: #d5e9d9;
            font-size: 13px;
        }

        .detail-header h2 {
            font-size: 27px;
            margin: 12px 0;
        }

        .detail-header p {
            font-size: 14px;
            color: #e0eee3;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px #00000008;
        }

        .content-card h3 {
            color: #244a32;
            font-size: 17px;
            margin-bottom: 20px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .info-item {
            padding: 17px;
            background: #f7faf6;
            border: 1px solid #edf2eb;
            border-radius: 9px;
        }

        .info-item p {
            color: #78857b;
            font-size: 12px;
            margin-bottom: 9px;
        }

        .info-item h4 {
            color: #1b593b;
            font-size: 17px;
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
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .info-grid {
                grid-template-columns: 1fr;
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
        <a href="{{ route('dashboard') }}">▦ Dashboard</a>

        <a href="{{ route('varietas.index') }}" class="active">
            ▤ Data Varietas
        </a>

        <a href="{{ route('kriteria.index') }}">◈ Kriteria</a>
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
                <h2>Detail Varietas</h2>
                <p>Informasi lengkap varietas padi unggul</p>
            </div>

            <div class="admin">
                🌱 Sistem Informasi Padi Unggul
            </div>
        </div>

        <a href="{{ route('varietas.index') }}" class="back-button">
            ← Kembali ke Data Varietas
        </a>

        <!-- IDENTITAS VARIETAS -->
        <section class="detail-header">

            <small>KODE VARIETAS: {{ $varietas->kode }}</small>

            <h2>{{ $varietas->nama_varietas }}</h2>

            <p>
                Ekosistem: {{ $varietas->ekosistem }}
                &nbsp; | &nbsp;
                Tahun dilepas: {{ $varietas->tahun_dilepas ?? '-' }}
            </p>

        </section>

        <!-- INFORMASI UMUM -->
        <section class="content-card">

            <h3>Informasi Umum</h3>

            <div class="info-grid">

                <div class="info-item">
                    <p>Kode Varietas</p>
                    <h4>{{ $varietas->kode }}</h4>
                </div>

                <div class="info-item">
                    <p>Nama Varietas</p>
                    <h4>{{ $varietas->nama_varietas }}</h4>
                </div>

                <div class="info-item">
                    <p>Ekosistem</p>
                    <h4>{{ $varietas->ekosistem }}</h4>
                </div>

                <div class="info-item">
                    <p>Tahun Dilepas</p>
                    <h4>{{ $varietas->tahun_dilepas ?? '-' }}</h4>
                </div>

            </div>

        </section>

        <!-- KARAKTERISTIK TANAMAN -->
        <section class="content-card">

            <h3>Karakteristik Tanaman</h3>

            <div class="info-grid">

                <div class="info-item">
                    <p>Umur Tanaman</p>
                    <h4>{{ $varietas->umur_tanaman }} Hari</h4>
                </div>

                <div class="info-item">
                    <p>Tinggi Tanaman</p>
                    <h4>{{ $varietas->tinggi_tanaman }} cm</h4>
                </div>

            </div>

        </section>

        <!-- HASIL PRODUKSI -->
        <section class="content-card">

            <h3>Informasi Hasil Produksi</h3>

            <div class="info-grid">

                <div class="info-item">
                    <p>Rata-rata Hasil</p>
                    <h4>{{ $varietas->rata_rata_hasil }} t/ha GKG</h4>
                </div>

                <div class="info-item">
                    <p>Potensi Hasil</p>
                    <h4>{{ $varietas->potensi_hasil }} t/ha GKG</h4>
                </div>

            </div>

        </section>

        <div class="footer">
            © 2026 PADI UNGGUL | Sistem Pendukung Keputusan Pemilihan Varietas Padi
        </div>

    </main>

</body>
</html>
