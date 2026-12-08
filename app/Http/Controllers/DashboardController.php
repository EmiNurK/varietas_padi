<?php

namespace App\Http\Controllers;

use App\Models\Varietas;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Halaman Dashboard
    public function index()
    {
        $totalVarietas = Varietas::count();

        $totalEkosistem = Varietas::distinct('ekosistem')->count('ekosistem');
        $jumlahPerEkosistem = Varietas::select('ekosistem')
    ->selectRaw('COUNT(*) as total')
    ->groupBy('ekosistem')
    ->orderBy('ekosistem')
    ->get();

        $rataRataHasil = Varietas::avg('rata_rata_hasil');

        $varietasTerbaru = Varietas::orderBy('tahun_dilepas', 'desc')
            ->take(5)
            ->get();
            // Data untuk grafik perbandingan SAW dan TOPSIS
$dataGrafik = Varietas::all();

$bobot = [
    'potensi_hasil' => 0.30,
    'rata_rata_hasil' => 0.35,
    'umur_tanaman' => 0.20,
    'tinggi_tanaman' => 0.15,
];

// Normalisasi SAW
$maksimum = [
    'potensi_hasil' => $dataGrafik->max('potensi_hasil'),
    'rata_rata_hasil' => $dataGrafik->max('rata_rata_hasil'),
];

$minimum = [
    'umur_tanaman' => $dataGrafik->min('umur_tanaman'),
    'tinggi_tanaman' => $dataGrafik->min('tinggi_tanaman'),
];

// Normalisasi TOPSIS
$penyebut = [
    'potensi_hasil' => sqrt($dataGrafik->sum(fn($item) => pow($item->potensi_hasil, 2))),
    'rata_rata_hasil' => sqrt($dataGrafik->sum(fn($item) => pow($item->rata_rata_hasil, 2))),
    'umur_tanaman' => sqrt($dataGrafik->sum(fn($item) => pow($item->umur_tanaman, 2))),
    'tinggi_tanaman' => sqrt($dataGrafik->sum(fn($item) => pow($item->tinggi_tanaman, 2))),
];

foreach ($dataGrafik as $item) {
    // Nilai SAW
    $item->nilai_saw =
        ($item->potensi_hasil / $maksimum['potensi_hasil'] * $bobot['potensi_hasil']) +
        ($item->rata_rata_hasil / $maksimum['rata_rata_hasil'] * $bobot['rata_rata_hasil']) +
        ($minimum['umur_tanaman'] / $item->umur_tanaman * $bobot['umur_tanaman']) +
        ($minimum['tinggi_tanaman'] / $item->tinggi_tanaman * $bobot['tinggi_tanaman']);

    // Nilai normalisasi terbobot TOPSIS
    $item->y1 = ($item->potensi_hasil / $penyebut['potensi_hasil']) * $bobot['potensi_hasil'];
    $item->y2 = ($item->rata_rata_hasil / $penyebut['rata_rata_hasil']) * $bobot['rata_rata_hasil'];
    $item->y3 = ($item->umur_tanaman / $penyebut['umur_tanaman']) * $bobot['umur_tanaman'];
    $item->y4 = ($item->tinggi_tanaman / $penyebut['tinggi_tanaman']) * $bobot['tinggi_tanaman'];
}

$idealPositif = [
    'y1' => $dataGrafik->max('y1'),
    'y2' => $dataGrafik->max('y2'),
    'y3' => $dataGrafik->min('y3'),
    'y4' => $dataGrafik->min('y4'),
];

$idealNegatif = [
    'y1' => $dataGrafik->min('y1'),
    'y2' => $dataGrafik->min('y2'),
    'y3' => $dataGrafik->max('y3'),
    'y4' => $dataGrafik->max('y4'),
];

foreach ($dataGrafik as $item) {
    $dPositif = sqrt(
        pow($item->y1 - $idealPositif['y1'], 2) +
        pow($item->y2 - $idealPositif['y2'], 2) +
        pow($item->y3 - $idealPositif['y3'], 2) +
        pow($item->y4 - $idealPositif['y4'], 2)
    );

    $dNegatif = sqrt(
        pow($item->y1 - $idealNegatif['y1'], 2) +
        pow($item->y2 - $idealNegatif['y2'], 2) +
        pow($item->y3 - $idealNegatif['y3'], 2) +
        pow($item->y4 - $idealNegatif['y4'], 2)
    );

    $item->nilai_topsis = $dNegatif / ($dPositif + $dNegatif);
}

// Ambil 10 varietas terbaik berdasarkan SAW
$grafikPerbandingan = $dataGrafik
    ->sortByDesc('nilai_saw')
    ->take(10)
    ->values();

        return view('dashboard', compact(
    'totalVarietas',
    'totalEkosistem',
    'rataRataHasil',
    'varietasTerbaru',
    'jumlahPerEkosistem',
    'grafikPerbandingan'
    ));
    }

    // Halaman Data Varietas
    public function varietas(Request $request)
    {
        $query = Varietas::query();

        // Pencarian kode atau nama varietas
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                  ->orWhere('nama_varietas', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan ekosistem
        if ($request->filled('ekosistem')) {
            $query->where('ekosistem', $request->ekosistem);
        }

        $varietas = $query->orderBy('kode', 'asc')
            ->paginate(10)
            ->withQueryString();

        $daftarEkosistem = Varietas::select('ekosistem')
            ->distinct()
            ->orderBy('ekosistem')
            ->pluck('ekosistem');

        return view('varietas.index', compact(
            'varietas',
            'daftarEkosistem'
        ));
    }

    // Halaman Detail Varietas
    public function detail($id)
    {
        $varietas = Varietas::findOrFail($id);

        return view('varietas.detail', compact('varietas'));
    }
    // Halaman Kriteria SPK
    public function kriteria()
    {
    $kriteria = [
        [
            'kode' => 'C1',
            'nama' => 'Potensi Hasil',
            'bobot' => 0.30,
            'atribut' => 'Benefit',
            'keterangan' => 'Semakin tinggi potensi hasil, semakin baik.'
        ],
        [
            'kode' => 'C2',
            'nama' => 'Rata-rata Hasil',
            'bobot' => 0.35,
            'atribut' => 'Benefit',
            'keterangan' => 'Semakin tinggi rata-rata hasil, semakin baik.'
        ],
        [
            'kode' => 'C3',
            'nama' => 'Umur Tanaman',
            'bobot' => 0.20,
            'atribut' => 'Cost',
            'keterangan' => 'Semakin singkat umur tanaman, semakin baik.'
        ],
        [
            'kode' => 'C4',
            'nama' => 'Tinggi Tanaman',
            'bobot' => 0.15,
            'atribut' => 'Cost',
            'keterangan' => 'Semakin rendah tanaman, semakin baik.'
        ],
    ];

    return view('kriteria.index', compact('kriteria'));
    }
}
