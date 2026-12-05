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
        if (! Schema::hasColumn('order_onlines', 'metode_pembayaran')) {
            Schema::table('order_onlines', function (Blueprint $table) {
                $table->enum('metode_pembayaran', ['cash', 'transfer', 'qris'])->default('cash')->after('biaya_jemput_antar')->comment('Metode pembayaran pesanan online');
            });
        } else {
            // If column exists but doesn't accept qris, try to modify it (best-effort)
            try {
                Schema::table('order_onlines', function (Blueprint $table) {
                    $table->enum('metode_pembayaran', ['cash', 'transfer', 'qris'])->default('cash')->change();
                });
            } catch (\Exception $e) {
                // ignore modification errors; user can adjust DB manually
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('order_onlines', 'metode_pembayaran')) {
            Schema::table('order_onlines', function (Blueprint $table) {
                $table->dropColumn('metode_pembayaran');
            });
        }
    }
};
