<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            // Ubah kolom status supaya ada 'Pending'
            $table->enum('status', ['Pending', 'Dipinjam', 'Kembali', 'Terlambat'])
                ->default('Pending')
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            // Kembalikan ke enum lama jika rollback
            $table->enum('status', ['Dipinjam', 'Kembali', 'Terlambat'])
                ->default('Dipinjam')
                ->change();
        });
    }
};