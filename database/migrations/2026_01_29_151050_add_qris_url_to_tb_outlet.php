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
        Schema::table('tb_outlet', function (Blueprint $table) {
            $table->string('qris_qr_url')->nullable()->after('bank_account_name')->comment('URL gambar QRIS (opsional)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tb_outlet', function (Blueprint $table) {
            $table->dropColumn('qris_qr_url');
        });
    }
};
