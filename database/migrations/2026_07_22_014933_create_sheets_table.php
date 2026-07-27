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
        // Gunakan Schema::create untuk MEMBUAT tabel baru
        Schema::create('sheets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('gid');
            $table->integer('header_row')->default(2); // Indeks baris header
            $table->integer('start_col')->default(1);  // Indeks kolom awal
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sheets');
    }
};