<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('destinasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('lokasi');
            $table->text('deskripsi');
            $table->unsignedBigInteger('harga_tiket')->default(0);
            $table->string('gambar');            // path: destinasi/gambar/xxxx.jpg
            $table->string('brosur')->nullable(); // path: destinasi/brosur/xxxx.pdf
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destinasis');
    }
};
