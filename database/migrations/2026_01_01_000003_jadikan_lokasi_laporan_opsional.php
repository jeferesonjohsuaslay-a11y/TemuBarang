<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Lokasi kejadian tidak lagi wajib diisi, jadi kolomnya dibuat nullable.
 * Baris lama yang sudah terisi tidak terpengaruh.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_barang', function (Blueprint $table) {
            $table->string('lokasi', 150)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('laporan_barang', function (Blueprint $table) {
            $table->string('lokasi', 150)->nullable(false)->change();
        });
    }
};
