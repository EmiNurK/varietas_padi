<?php

namespace App\Services;

use App\Models\Varietas;

class SensitivitasService
{
  // Bobot awal C1, C2, C3, C4
private array $bobotAwal = [0.30, 0.35, 0.20, 0.15];

// Jenis kriteria
private array $benefit = [true, true, false, false];

// Mengambil matriks keputusan dari database
private function matriksKeputusan()
{
    $data = Varietas::orderBy('kode')->get();

    $matriks = [];

    foreach ($data as $item) {
        $matriks[] = [
            (float) $item->potensi_hasil,
            (float) $item->rata_rata_hasil,
            (float) $item->umur_tanaman,
            (float) $item->tinggi_tanaman,
        ];
    }

    return $matriks;
}

// Menghitung nilai SAW
private function hitungSAW(array $X, array $bobot)
{
    $maksimum = [];
    $minimum = [];

    for ($j = 0; $j < 4; $j++) {
        $kolom = array_column($X, $j);

        $maksimum[$j] = max($kolom);
        $minimum[$j] = min($kolom);
    }

    $hasil = [];

    foreach ($X as $baris) {
        $nilai = 0;

        for ($j = 0; $j < 4; $j++) {
            $normalisasi = $this->benefit[$j]
                ? $baris[$j] / $maksimum[$j]
                : $minimum[$j] / $baris[$j];

            $nilai += $normalisasi * $bobot[$j];
        }

        $hasil[] = $nilai;
    }

    return $hasil;
}

// Menghitung nilai TOPSIS
private function hitungTOPSIS(array $X, array $bobot)
{
    $penyebut = [];

    for ($j = 0; $j < 4; $j++) {
        $jumlah = 0;

        foreach ($X as $baris) {
            $jumlah += pow($baris[$j], 2);
        }

        $penyebut[$j] = sqrt($jumlah);
    }

    $normalisasiTerbobot = [];

    foreach ($X as $baris) {
        $nilai = [];

        for ($j = 0; $j < 4; $j++) {
            $nilai[$j] = ($baris[$j] / $penyebut[$j]) * $bobot[$j];
        }

        $normalisasiTerbobot[] = $nilai;
    }

    $idealPositif = [];
    $idealNegatif = [];

    for ($j = 0; $j < 4; $j++) {
        $kolom = array_column($normalisasiTerbobot, $j);

        $idealPositif[$j] = $this->benefit[$j]
            ? max($kolom) : min($kolom);

        $idealNegatif[$j] = $this->benefit[$j]
            ? min($kolom) : max($kolom);
    }

    $hasil = [];

    foreach ($normalisasiTerbobot as $baris) {
        $dPositif = 0;
        $dNegatif = 0;

        for ($j = 0; $j < 4; $j++) {
            $dPositif += pow($baris[$j] - $idealPositif[$j], 2);
            $dNegatif += pow($baris[$j] - $idealNegatif[$j], 2);
        }

        $dPositif = sqrt($dPositif);
        $dNegatif = sqrt($dNegatif);

        $hasil[] = $dNegatif / ($dPositif + $dNegatif);
    }
// Menghitung peringkat, nilai terbesar mendapat peringkat 1
private function hitungPeringkat(array $nilai)
{
    $urut = $nilai;
    rsort($urut);

    $peringkat = [];

    foreach ($nilai as $index => $value) {
        $posisi = array_search($value, $urut);

        // Menggunakan metode min jika terdapat nilai yang sama
        $peringkat[$index] = $posisi + 1;
    }

    return $peringkat;
}

// Menghitung korelasi Spearman
private function hitungSpearman(array $rankA, array $rankB)
{
    $n = count($rankA);

    $rataA = array_sum($rankA) / $n;
    $rataB = array_sum($rankB) / $n;

    $pembilang = 0;
    $penyebutA = 0;
    $penyebutB = 0;

    for ($i = 0; $i < $n; $i++) {
        $selisihA = $rankA[$i] - $rataA;
        $selisihB = $rankB[$i] - $rataB;

        $pembilang += $selisihA * $selisihB;
        $penyebutA += pow($selisihA, 2);
        $penyebutB += pow($selisihB, 2);
    }

    $penyebut = sqrt($penyebutA * $penyebutB);

    return $penyebut == 0 ? 0 : $pembilang / $penyebut;
}
    return $hasil;
}
}