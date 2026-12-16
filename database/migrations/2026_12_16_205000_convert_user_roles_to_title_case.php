<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('Peminjam')->change();
        });

        DB::table('users')->where('role', 'admin')->update(['role' => 'Admin']);
        DB::table('users')->where('role', 'peminjam')->update(['role' => 'Peminjam']);

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['Admin', 'Peminjam'])
                ->default('Peminjam')
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('peminjam')->change();
        });

        DB::table('users')->where('role', 'Admin')->update(['role' => 'admin']);
        DB::table('users')->where('role', 'Peminjam')->update(['role' => 'peminjam']);

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'peminjam'])
                ->default('peminjam')
                ->change();
        });
    }
};
