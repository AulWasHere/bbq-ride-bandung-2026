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
        Schema::create('tikets', function (Blueprint $table) {
            $table->id(); // Ini otomatis jadi id_tiket (Primary Key)
            $table->string('nama_pengunjung');
            $table->string('qr_code')->unique(); // unique agar kode QR tidak ada yang kembar
            $table->enum('status', ['Belum Digunakan', 'Dalam Acara', 'Sudah Dicek'])->default('Belum Digunakan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tikets');
    }
};
