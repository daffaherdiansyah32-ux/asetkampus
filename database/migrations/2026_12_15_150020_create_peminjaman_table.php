<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();

            $table->foreignId('aset_id')
                ->constrained('aset')
                ->restrictOnDelete();

            $table->foreignId('peminjam_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('disetujui_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->date('tanggal_pinjam');
            $table->date('tanggal_rencana_kembali');
            $table->date('tanggal_dikembalikan')->nullable();

            $table->text('tujuan')->nullable();

            $table->enum('status', [
                'menunggu',
                'disetujui',
                'ditolak',
                'dipinjam',
                'dikembalikan'
            ])->default('menunggu');

            $table->text('catatan_admin')->nullable();

            $table->timestamps();

            $table->index(['status', 'tanggal_pinjam']);
            $table->index('peminjam_id');
            $table->index('aset_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
