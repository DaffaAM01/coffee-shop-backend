<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('transaksi', function (Blueprint $table) {
        $table->enum('status_pembayaran', [
            'Belum Bayar',
            'Lunas'
        ])->default('Belum Bayar');

        $table->enum('status_pesanan', [
            'Pending',
            'Diproses',
            'Dikirim',
            'Selesai',
            'Dibatalkan'
        ])->default('Pending');
    });
}

public function down()
{
    Schema::table('transaksi', function (Blueprint $table) {
        $table->dropColumn([
            'status_pembayaran',
            'status_pesanan'
        ]);
    });
}
};
