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
        Schema::table('order_onlines', function (Blueprint $table) {
            // Add column if it doesn't exist
            if (!Schema::hasColumn('order_onlines', 'tgl_pembayaran_dikonfirmasi')) {
                $table->dateTime('tgl_pembayaran_dikonfirmasi')->nullable()->after('status_pembayaran');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_onlines', function (Blueprint $table) {
            if (Schema::hasColumn('order_onlines', 'tgl_pembayaran_dikonfirmasi')) {
                $table->dropColumn('tgl_pembayaran_dikonfirmasi');
            }
        });
    }
};
