<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ulasans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destinasi_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');   // 1 - 5
            $table->text('komentar');
            $table->timestamps();

            // satu pengguna hanya boleh mengulas satu destinasi satu kali
            $table->unique(['destinasi_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasans');
    }
};
