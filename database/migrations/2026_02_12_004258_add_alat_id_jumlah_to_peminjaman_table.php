<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            if (!Schema::hasColumn('peminjaman', 'alat_id')) {
                $table->unsignedBigInteger('alat_id')->after('user_id');
                $table->foreign('alat_id')->references('id')->on('alats')->onDelete('cascade');
            }

            if (!Schema::hasColumn('peminjaman', 'jumlah')) {
                $table->integer('jumlah')->after('alat_id')->default(1);
            }
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            if (Schema::hasColumn('peminjaman', 'jumlah')) {
                $table->dropColumn('jumlah');
            }
            if (Schema::hasColumn('peminjaman', 'alat_id')) {
                $table->dropForeign(['alat_id']);
                $table->dropColumn('alat_id');
            }
        });
    }
};