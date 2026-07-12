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
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique();
            $table->date('tanggal');
            $table->enum('tipe_transaksi',[
                'Offline',
                'Online'
            ])->default('Offline');
            $table->string('nama_pelanggan');
            $table->string('no_hp')->nullable();
            $table->text('alamat')->nullable();
            $table->foreignId('barang_id')
                  ->constrained('barang')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
            $table->integer('jumlah');
            $table->decimal('harga',15,2);
            $table->decimal('total',15,2);
            $table->enum('metode_pembayaran',[
                'Cash',
                'Qris',
                'Transfer',
                'COD'
            ]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
