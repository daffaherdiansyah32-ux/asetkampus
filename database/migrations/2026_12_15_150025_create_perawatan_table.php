<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perawatan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('aset_id')
                ->constrained('aset')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('peminjaman_id')
                ->nullable()
                ->constrained('peminjaman')
                ->nullOnDelete();

            $table->enum('jenis', [
                'pemeriksaan',
                'perbaikan',
                'perubahan_kondisi'
            ]);

            $table->string('kondisi_sebelum', 50)->nullable();
            $table->string('kondisi_sesudah', 50)->nullable();

            $table->date('tanggal');

            $table->text('deskripsi')->nullable();

            $table->decimal('biaya', 12, 2)->default(0);

            $table->timestamps();

            $table->index(['aset_id', 'tanggal']);
            $table->index('jenis');
            $table->index('user_id');
            $table->index('peminjaman_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perawatan');
    }
};
