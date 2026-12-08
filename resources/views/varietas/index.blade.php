<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Varietas | PADI UNGGUL</title>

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
        }

        .page-heading {
            margin-bottom: 22px;
        }

        .page-heading h3 {
            color: #244a32;
            font-size: 19px;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: #78857b;
            font-size: 13px;
        }

        .summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 20px 23px;
            border-radius: 12px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px #00000008;
        }

        .summary p {
            color: #78857b;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .summary h2 {
            color: #1b593b;
            font-size: 25px;
        }

        .summary small {
            color: #8b968d;
        }

        .table-container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000008;
        }

        .filter-form {
            display: flex;
            gap: 12px;
            margin: 20px 0;
            flex-wrap: wrap;
        }

        .filter-form input,
        .filter-form select {
            padding: 11px 13px;
            border: 1px solid #dce5dc;
            border-radius: 7px;
            font-size: 13px;
            outline: none;
            background: white;
        }

        .filter-form input {
            flex: 1;
            min-width: 200px;
        }

        .filter-form input:focus,
        .filter-form select:focus {
            border-color: #398653;
        }

        .btn {
            padding: 11px 18px;
            border: none;
            border-radius: 7px;
            background: #1b593b;
            color: white;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
        }

        .btn:hover {
            background: #287244;
        }

        .btn-reset {
            background: #e9eee9;
            color: #405346;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            min-width: 850px;
        }

        th {
            background: #edf5ed;
            color: #315b3e;
            text-align: left;
            padding: 14px 12px;
            white-space: nowrap;
        }

        td {
            padding: 14px 12px;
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
            white-space: nowrap;
        }

        .pagination {
            margin-top: 22px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 13px;
        }

        .pagination nav div {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            padding: 7px 11px;
            border: 1px solid #dce5dc;
            border-radius: 5px;
            color: #315b3e;
            text-decoration: none;
        }

        .pagination [aria-current="page"] span {
            background: #1b593b;
            color: white;
            border-color: #1b593b;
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
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }

            .summary {
                align-items: flex-start;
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
                <h2>Data Varietas</h2>
                <p>Informasi seluruh varietas padi unggul</p>
            </div>

            <div class="admin">
                🌱 Sistem Informasi Padi Unggul
            </div>
        </div>

        <div class="page-heading">
            <h3>Daftar Varietas Padi</h3>
            <p>Data varietas yang digunakan dalam proses analisis SPK.</p>
        </div>

        <!-- JUMLAH DATA -->
        <section class="summary">
            <div>
                <p>Total Data Varietas</p>
                <h2>{{ $varietas->total() }}</h2>
                <small>Varietas padi terdaftar</small>
            </div>

            <div style="font-size: 35px;">🌾</div>
        </section>

        <!-- TABEL DATA -->
        <section class="table-container">

            <h3 style="color: #244a32;">Daftar Data Varietas</h3>

            <!-- PENCARIAN DAN FILTER -->
            <form action="{{ route('varietas.index') }}"
                  method="GET"
                  class="filter-form">

                <input
                    type="text"
                    name="search"
                    placeholder="Cari kode atau nama varietas..."
                    value="{{ request('search') }}"
                >

                <select name="ekosistem">
                    <option value="">Semua Ekosistem</option>

                    @foreach ($daftarEkosistem as $ekosistem)
                        <option value="{{ $ekosistem }}"
                            {{ request('ekosistem') == $ekosistem ? 'selected' : '' }}>
                            {{ $ekosistem }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn">
                    Cari Data
                </button>

                <a href="{{ route('varietas.index') }}"
                   class="btn btn-reset">
                    Reset
                </a>

            </form>

            <!-- TABEL -->
            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode</th>
                            <th>Nama Varietas</th>
                            <th>Ekosistem</th>
                            <th>Tahun Dilepas</th>
                            <th>Umur (Hari)</th>
                            <th>Tinggi (cm)</th>
                            <th>Rata-rata Hasil</th>
                            <th>Potensi Hasil</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($varietas as $index => $item)
                            <tr>
                                <td>
                                    {{ $varietas->firstItem() + $index }}
                                </td>

                                <td>{{ $item->kode }}</td>

                                <td>{{ $item->nama_varietas }}</td>

                                <td>
                                    <span class="badge">
                                        {{ $item->ekosistem }}
                                    </span>
                                </td>

                                <td>{{ $item->tahun_dilepas ?? '-' }}</td>

                                <td>{{ $item->umur_tanaman }}</td>

                                <td>{{ $item->tinggi_tanaman }}</td>

                                <td>{{ $item->rata_rata_hasil }} t/ha</td>

                                <td>{{ $item->potensi_hasil }} t/ha</td>
                                <td>
                                <a href="{{ route('varietas.detail', $item->id) }}" class="btn">
                                Detail
                                </a>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="10"> style="text-align: center;">
                                    Data varietas tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>

            </div>

            <!-- PAGINATION -->
            <div class="pagination">
                {{ $varietas->links() }}
            </div>

        </section>

        <div class="footer">
            © 2026 PADI UNGGUL | Sistem Pendukung Keputusan Pemilihan Varietas Padi
        </div>

    </main>

</body>
</html>