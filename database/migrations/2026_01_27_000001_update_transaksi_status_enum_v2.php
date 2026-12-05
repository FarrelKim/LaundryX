<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, add a temporary column
        Schema::table('tb_transaksi', function (Blueprint $table) {
            $table->string('status_temp', 50)->nullable();
        });

        // Map old values to new values
        DB::statement("UPDATE tb_transaksi SET status_temp = CASE 
            WHEN status = 'baru' THEN 'menunggu'
            WHEN status = 'proses' THEN 'sedang_diproses'
            WHEN status = 'selesai' THEN 'siap_ambil'
            WHEN status = 'diambil' THEN 'diambil'
            ELSE 'menunggu'
        END");

        // Drop old column and rename new one
        Schema::table('tb_transaksi', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('tb_transaksi', function (Blueprint $table) {
            $table->renameColumn('status_temp', 'status');
        });

        // Convert to proper enum
        Schema::table('tb_transaksi', function (Blueprint $table) {
            $table->enum('status', [
                'menunggu',
                'dalam_antrian',
                'sedang_diproses',
                'siap_ambil',
                'diambil'
            ])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add temporary column
        Schema::table('tb_transaksi', function (Blueprint $table) {
            $table->string('status_temp', 50)->nullable();
        });

        // Map new values back to old values
        DB::statement("UPDATE tb_transaksi SET status_temp = CASE 
            WHEN status = 'menunggu' THEN 'baru'
            WHEN status = 'dalam_antrian' THEN 'baru'
            WHEN status = 'sedang_diproses' THEN 'proses'
            WHEN status = 'siap_ambil' THEN 'selesai'
            WHEN status = 'diambil' THEN 'diambil'
            ELSE 'baru'
        END");

        // Drop old column and rename
        Schema::table('tb_transaksi', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('tb_transaksi', function (Blueprint $table) {
            $table->renameColumn('status_temp', 'status');
        });

        // Convert back to old enum
        Schema::table('tb_transaksi', function (Blueprint $table) {
            $table->enum('status', ['baru', 'proses', 'selesai', 'diambil'])->change();
        });
    }
};
