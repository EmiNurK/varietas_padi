<?php

namespace App\Http\Controllers;

use App\Models\Varietas;

class TOPSISController extends Controller
{
    public function index()
    {
        // Mengambil seluruh data varietas
        $varietas = Varietas::all();

        // Bobot setiap kriteria
        $bobot = [
            'potensi_hasil' => 0.30,
            'rata_rata_hasil' => 0.35,
            'umur_tanaman' => 0.20,
            'tinggi_tanaman' => 0.15,
        ];

        // Menghitung penyebut normalisasi vektor
        $penyebut = [
            'potensi_hasil' => sqrt($varietas->sum(fn($item) => pow($item->potensi_hasil, 2))),
            'rata_rata_hasil' => sqrt($varietas->sum(fn($item) => pow($item->rata_rata_hasil, 2))),
            'umur_tanaman' => sqrt($varietas->sum(fn($item) => pow($item->umur_tanaman, 2))),
            'tinggi_tanaman' => sqrt($varietas->sum(fn($item) => pow($item->tinggi_tanaman, 2))),
        ];

        // Normalisasi dan pembobotan
        foreach ($varietas as $item) {
            $item->y1 = ($item->potensi_hasil / $penyebut['potensi_hasil']) * $bobot['potensi_hasil'];
            $item->y2 = ($item->rata_rata_hasil / $penyebut['rata_rata_hasil']) * $bobot['rata_rata_hasil'];
            $item->y3 = ($item->umur_tanaman / $penyebut['umur_tanaman']) * $bobot['umur_tanaman'];
            $item->y4 = ($item->tinggi_tanaman / $penyebut['tinggi_tanaman']) * $bobot['tinggi_tanaman'];
        }

        // Solusi ideal positif dan negatif
        $idealPositif = [
            'y1' => $varietas->max('y1'),
            'y2' => $varietas->max('y2'),
            'y3' => $varietas->min('y3'),
            'y4' => $varietas->min('y4'),
        ];

        $idealNegatif = [
            'y1' => $varietas->min('y1'),
            'y2' => $varietas->min('y2'),
            'y3' => $varietas->max('y3'),
            'y4' => $varietas->max('y4'),
        ];

        // Menghitung jarak solusi ideal positif dan negatif
        foreach ($varietas as $item) {
            $item->d_positif = sqrt(
                pow($item->y1 - $idealPositif['y1'], 2) +
                pow($item->y2 - $idealPositif['y2'], 2) +
                pow($item->y3 - $idealPositif['y3'], 2) +
                pow($item->y4 - $idealPositif['y4'], 2)
            );

            $item->d_negatif = sqrt(
                pow($item->y1 - $idealNegatif['y1'], 2) +
                pow($item->y2 - $idealNegatif['y2'], 2) +
                pow($item->y3 - $idealNegatif['y3'], 2) +
                pow($item->y4 - $idealNegatif['y4'], 2)
            );

            // Nilai preferensi TOPSIS
            $item->nilai_topsis = $item->d_negatif /
                ($item->d_positif + $item->d_negatif);
        }

        // Mengurutkan nilai terbesar ke terkecil
        $hasilTOPSIS = $varietas->sortByDesc('nilai_topsis')->values();

        // Menentukan peringkat
        $peringkat = 0;
        $nomor = 0;
        $nilaiSebelumnya = null;

        foreach ($hasilTOPSIS as $item) {
            $nomor++;

            if ($nilaiSebelumnya === null || $item->nilai_topsis != $nilaiSebelumnya) {
                $peringkat = $nomor;
            }

            $item->peringkat = $peringkat;
            $nilaiSebelumnya = $item->nilai_topsis;
        }

        return view('topsis.index', compact(
            'hasilTOPSIS',
            'bobot'
        ));
    }
}