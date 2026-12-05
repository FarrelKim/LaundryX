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
        Schema::create('tb_notifikasi', function (Blueprint $table) {
            $table->id();
            $table->string('tipe'); // 'belum_bayar', 'promo', 'reminder', 'batas_waktu'
            $table->text('pesan');
            $table->string('status')->default('unread'); // 'unread', 'read'
            $table->unsignedBigInteger('id_transaksi')->nullable();
            $table->unsignedBigInteger('id_member')->nullable();
            $table->unsignedBigInteger('id_user')->nullable();
            $table->timestamp('dibaca_at')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('id_transaksi')->references('id')->on('tb_transaksi')->onDelete('cascade');
            $table->foreign('id_member')->references('id')->on('tb_member')->onDelete('cascade');
            $table->foreign('id_user')->references('id')->on('tb_user')->onDelete('cascade');

            // Index
            $table->index('status');
            $table->index('tipe');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_notifikasi');
    }
};
