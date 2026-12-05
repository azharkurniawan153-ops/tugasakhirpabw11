<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('destinasis', function (Blueprint $table) {
            // pemilik destinasi (nullable: data lama dari CRUD web belum punya pemilik)
            $table->foreignId('user_id')->nullable()->after('id')
                ->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('destinasis', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
