<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aset', function (Blueprint $table) {
            $table->id();

            $table->string('kode_aset', 50)->unique();
            $table->string('nama_aset', 150);

            $table->foreignId('kategori_aset_id')
                ->constrained('kategori_aset')
                ->restrictOnDelete();

            $table->foreignId('lokasi_id')
                ->nullable()
                ->constrained('lokasi')
                ->nullOnDelete();

            $table->string('merk', 100)->nullable();
            $table->text('deskripsi')->nullable();

            $table->enum('kondisi', [
                'baik',
                'rusak',
                'perlu_perawatan'
            ])->default('baik');

            $table->enum('status', [
                'tersedia',
                'dipinjam',
                'rusak',
                'perawatan'
            ])->default('tersedia');

            $table->string('foto_path')->nullable();

            $table->timestamps();

            $table->index(['kategori_aset_id', 'status']);
            $table->index('lokasi_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aset');
    }
};
