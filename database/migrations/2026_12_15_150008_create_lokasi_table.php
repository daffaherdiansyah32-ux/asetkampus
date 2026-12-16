<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lokasi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_lokasi', 30)->unique();
            $table->string('nama_lokasi', 100);
            $table->string('gedung', 100)->nullable();
            $table->string('ruangan', 100)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index('nama_lokasi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lokasi');
    }
};
