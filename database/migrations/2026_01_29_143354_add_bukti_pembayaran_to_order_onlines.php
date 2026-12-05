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
            $table->string('bukti_pembayaran')->nullable()->after('metode_pembayaran')->comment('Path file bukti pembayaran transfer');
            $table->timestamp('tgl_upload_bukti')->nullable()->after('bukti_pembayaran')->comment('Waktu upload bukti pembayaran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_onlines', function (Blueprint $table) {
            $table->dropColumn(['bukti_pembayaran', 'tgl_upload_bukti']);
        });
    }
};
