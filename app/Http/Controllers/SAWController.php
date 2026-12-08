<?php

namespace App\Http\Controllers;

use App\Models\Varietas;

class SAWController extends Controller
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

        // Menentukan nilai maksimum dan minimum
        $maksimum = [
            'potensi_hasil' => $varietas->max('potensi_hasil'),
            'rata_rata_hasil' => $varietas->max('rata_rata_hasil'),
        ];

        $minimum = [
            'umur_tanaman' => $varietas->min('umur_tanaman'),
            'tinggi_tanaman' => $varietas->min('tinggi_tanaman'),
        ];

        // Perhitungan normalisasi dan nilai preferensi SAW
        foreach ($varietas as $item) {

            // Normalisasi kriteria Benefit
            $r1 = $item->potensi_hasil / $maksimum['potensi_hasil'];
            $r2 = $item->rata_rata_hasil / $maksimum['rata_rata_hasil'];

            // Normalisasi kriteria Cost
            $r3 = $minimum['umur_tanaman'] / $item->umur_tanaman;
            $r4 = $minimum['tinggi_tanaman'] / $item->tinggi_tanaman;

            // Menghitung nilai preferensi
            $item->nilai_saw =
                ($r1 * $bobot['potensi_hasil']) +
                ($r2 * $bobot['rata_rata_hasil']) +
                ($r3 * $bobot['umur_tanaman']) +
                ($r4 * $bobot['tinggi_tanaman']);
        }

        // Mengurutkan nilai dari terbesar ke terkecil
        $hasilSAW = $varietas->sortByDesc('nilai_saw')->values();

        // Menentukan peringkat
        $peringkat = 0;
        $nomor = 0;
        $nilaiSebelumnya = null;

        foreach ($hasilSAW as $item) {
            $nomor++;

            if ($nilaiSebelumnya === null || $item->nilai_saw != $nilaiSebelumnya) {
                $peringkat = $nomor;
            }

            $item->peringkat = $peringkat;
            $nilaiSebelumnya = $item->nilai_saw;
        }

        return view('saw.index', compact(
            'hasilSAW',
            'bobot'
        ));
    }
}