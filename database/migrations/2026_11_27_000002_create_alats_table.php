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
        Schema::create('alats', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('kategori_id')
                ->constrained('kategori_alats')
                ->restrictOnDelete();
            $table->string('kode_alat')->unique();
            $table->string('nama_alat');
            $table->integer('stok_total');
            $table->integer('stok_tersedia');
            $table->enum('kondisi', ['Baik', 'Rusak Ringan'])->default('Baik');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alats');
    }
};
