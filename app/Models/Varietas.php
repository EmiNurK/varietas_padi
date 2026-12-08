<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Varietas extends Model
{
    protected $table = 'varietas';

    protected $fillable = [
        'kode',
        'nama_varietas',
        'ekosistem',
        'tahun_dilepas',
        'umur_tanaman',
        'tinggi_tanaman',
        'rata_rata_hasil',
        'potensi_hasil',
    ];

    protected function casts(): array
    {
        return [
            'tahun_dilepas' => 'integer',
            'umur_tanaman' => 'decimal:2',
            'tinggi_tanaman' => 'decimal:2',
            'rata_rata_hasil' => 'decimal:2',
            'potensi_hasil' => 'decimal:2',
        ];
    }
}