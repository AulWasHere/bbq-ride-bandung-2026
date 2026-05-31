<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
    {
        Schema::create('katalogs', function (Blueprint $table) {
            $table->id(); // Ini otomatis jadi id_katalog (Primary Key)
            $table->string('nama_pembuat');
            $table->string('jenis_kendaraan');
            $table->text('deskripsi_karya');
            $table->string('gambar_kendaraan')->nullable(); // nullable artinya boleh kosong dulu
            $table->timestamps(); // Ini otomatis mencatat waktu data dibuat
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('katalogs');
    }
};
