<?php

namespace App\Http\Controllers;

use App\Models\Varietas;

class PerbandinganController extends Controller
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

        // =====================================
        // PERHITUNGAN METODE SAW
        // =====================================

        $maksimum = [
            'potensi_hasil' => $varietas->max('potensi_hasil'),
            'rata_rata_hasil' => $varietas->max('rata_rata_hasil'),
        ];

        $minimum = [
            'umur_tanaman' => $varietas->min('umur_tanaman'),
            'tinggi_tanaman' => $varietas->min('tinggi_tanaman'),
        ];

        foreach ($varietas as $item) {
            $r1 = $item->potensi_hasil / $maksimum['potensi_hasil'];
            $r2 = $item->rata_rata_hasil / $maksimum['rata_rata_hasil'];
            $r3 = $minimum['umur_tanaman'] / $item->umur_tanaman;
            $r4 = $minimum['tinggi_tanaman'] / $item->tinggi_tanaman;

            $item->nilai_saw =
                ($r1 * $bobot['potensi_hasil']) +
                ($r2 * $bobot['rata_rata_hasil']) +
                ($r3 * $bobot['umur_tanaman']) +
                ($r4 * $bobot['tinggi_tanaman']);
        }

        // =====================================
        // PERHITUNGAN METODE TOPSIS
        // =====================================

        $penyebut = [
            'potensi_hasil' => sqrt($varietas->sum(fn($item) => pow($item->potensi_hasil, 2))),
            'rata_rata_hasil' => sqrt($varietas->sum(fn($item) => pow($item->rata_rata_hasil, 2))),
            'umur_tanaman' => sqrt($varietas->sum(fn($item) => pow($item->umur_tanaman, 2))),
            'tinggi_tanaman' => sqrt($varietas->sum(fn($item) => pow($item->tinggi_tanaman, 2))),
        ];

        foreach ($varietas as $item) {
            $item->y1 = ($item->potensi_hasil / $penyebut['potensi_hasil']) * $bobot['potensi_hasil'];
            $item->y2 = ($item->rata_rata_hasil / $penyebut['rata_rata_hasil']) * $bobot['rata_rata_hasil'];
            $item->y3 = ($item->umur_tanaman / $penyebut['umur_tanaman']) * $bobot['umur_tanaman'];
            $item->y4 = ($item->tinggi_tanaman / $penyebut['tinggi_tanaman']) * $bobot['tinggi_tanaman'];
        }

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

        foreach ($varietas as $item) {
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

        // =====================================
        // MENENTUKAN PERINGKAT SAW
        // =====================================

        $hasilSAW = $varietas->sortByDesc('nilai_saw')->values();

        $nomor = 0;
        $peringkat = 0;
        $nilaiSebelumnya = null;

        foreach ($hasilSAW as $item) {
            $nomor++;

            if ($nilaiSebelumnya === null || $item->nilai_saw != $nilaiSebelumnya) {
                $peringkat = $nomor;
            }

            $item->peringkat_saw = $peringkat;
            $nilaiSebelumnya = $item->nilai_saw;
        }

        // =====================================
        // MENENTUKAN PERINGKAT TOPSIS
        // =====================================

        $hasilTOPSIS = $varietas->sortByDesc('nilai_topsis')->values();

        $nomor = 0;
        $peringkat = 0;
        $nilaiSebelumnya = null;

        foreach ($hasilTOPSIS as $item) {
            $nomor++;

            if ($nilaiSebelumnya === null || $item->nilai_topsis != $nilaiSebelumnya) {
                $peringkat = $nomor;
            }

            $item->peringkat_topsis = $peringkat;
            $nilaiSebelumnya = $item->nilai_topsis;
        }

        // =====================================
        // MENYIAPKAN DATA PERBANDINGAN
        // =====================================

        $hasilPerbandingan = $varietas->map(function ($item) {
            $item->selisih_peringkat = abs(
                $item->peringkat_saw - $item->peringkat_topsis
            );

            return $item;
        })->sortBy('peringkat_saw')->values();

        return view('perbandingan.index', compact(
            'hasilPerbandingan'
        ));
    }
}