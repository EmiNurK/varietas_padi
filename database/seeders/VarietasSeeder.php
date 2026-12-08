<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Varietas;
use Illuminate\Support\Facades\DB;

class VarietasSeeder extends Seeder
{
    public function run(): void
    {
        $file = storage_path('app/imports/data_varietas.csv');

        if (!file_exists($file)) {
            $this->command->error('File data_varietas.csv tidak ditemukan!');
            return;
        }

        DB::transaction(function () use ($file) {
            $handle = fopen($file, 'r');

           // Membaca baris pertama sebagai header
            $header = fgetcsv($handle);

            // Menghapus karakter BOM dan spasi pada nama kolom
            $header = array_map(function ($kolom) {
    return trim(preg_replace('/^\xEF\xBB\xBF/', '', $kolom));
        }, $header);        
            $jumlah = 0;

            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) !== count($header)) {
                    continue;
                }

                $data = array_combine($header, $row);

                Varietas::updateOrCreate(
                    ['kode' => $data['kode']],
                    [
                        'nama_varietas' => $data['nama_varietas'],
                        'ekosistem' => $data['ekosistem'],
                        'tahun_dilepas' => $data['tahun_dilepas'] ?: null,
                        'umur_tanaman' => $data['umur_tanaman'],
                        'tinggi_tanaman' => $data['tinggi_tanaman'],
                        'rata_rata_hasil' => $data['rata_rata_hasil'],
                        'potensi_hasil' => $data['potensi_hasil'],
                    ]
                );

                $jumlah++;
            }

            fclose($handle);

            $this->command->info("Berhasil mengimpor {$jumlah} data varietas.");
        });
    }
}
