<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('varietas', function (Blueprint $table) {
            $table->id();

            // Identitas varietas
            $table->string('kode', 10)->unique();
            $table->string('nama_varietas');
            $table->string('ekosistem', 50);
            $table->year('tahun_dilepas')->nullable();

            // Kriteria penilaian
            $table->decimal('umur_tanaman', 8, 2);
            $table->decimal('tinggi_tanaman', 8, 2);
            $table->decimal('rata_rata_hasil', 8, 2);
            $table->decimal('potensi_hasil', 8, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('varietas');
    }
};