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
        Schema::table('tb_member', function (Blueprint $table) {
            $table->bigInteger('poin')->default(0)->after('tlp');
            $table->enum('tier', ['bronze', 'silver', 'gold', 'platinum'])->default('bronze')->after('poin');
        });

        Schema::create('tb_poin_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_member');
            $table->integer('poin');
            $table->string('tipe'); // 'earn' atau 'redeem'
            $table->text('keterangan')->nullable();
            $table->unsignedBigInteger('id_transaksi')->nullable();
            $table->timestamps();

            $table->foreign('id_member')->references('id')->on('tb_member')->onDelete('cascade');
            $table->foreign('id_transaksi')->references('id')->on('tb_transaksi')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_poin_history');
        Schema::table('tb_member', function (Blueprint $table) {
            $table->dropColumn(['poin', 'tier']);
        });
    }
};
