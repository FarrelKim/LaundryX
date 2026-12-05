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
        Schema::create('order_onlines', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_member');
            $table->unsignedBigInteger('id_outlet');
            $table->string('kode_order', 100)->unique();
            $table->text('alamat_pengiriman');
            $table->text('catatan')->nullable();
            $table->decimal('total_berat', 8, 2)->default(0);
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->decimal('biaya_jemput_antar', 12, 2)->default(0);
            $table->decimal('total_pembayaran', 12, 2)->default(0);
            $table->dateTime('jadwal_jemput');
            $table->dateTime('jadwal_antar')->nullable();
            $table->dateTime('tgl_jemput')->nullable();
            $table->dateTime('tgl_antar')->nullable();
            $table->enum('status_order', ['pending', 'dikonfirmasi', 'dijemput', 'sedang_diproses', 'siap_diantar', 'diantar', 'selesai', 'dibatalkan'])->default('pending');
            $table->enum('status_pembayaran', ['belum_bayar', 'lunas'])->default('belum_bayar');
            $table->enum('tipe_layanan', ['jemput_antar', 'ambil_sendiri'])->default('jemput_antar');
            $table->timestamps();

            $table->foreign('id_member')->references('id')->on('tb_member')->onDelete('cascade');
            $table->foreign('id_outlet')->references('id')->on('tb_outlet')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_onlines');
    }
};
