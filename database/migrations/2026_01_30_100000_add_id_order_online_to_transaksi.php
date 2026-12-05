<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIdOrderOnlineToTransaksi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tb_transaksi', function (Blueprint $table) {
            if (!Schema::hasColumn('tb_transaksi', 'id_order_online')) {
                $table->unsignedBigInteger('id_order_online')->nullable()->after('id_member')->comment('Link ke order_onlines jika berasal dari order online');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tb_transaksi', function (Blueprint $table) {
            if (Schema::hasColumn('tb_transaksi', 'id_order_online')) {
                $table->dropColumn('id_order_online');
            }
        });
    }
}
