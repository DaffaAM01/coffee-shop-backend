<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class SyncNeon extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-neon';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
{
    $this->info('Sinkronisasi MySQL -> PostgreSQL dimulai...');

    /*
    |--------------------------------------------------------------------------
    | USERS
    |--------------------------------------------------------------------------
    */

    DB::connection('pgsql')->table('users')->truncate();

    $users = DB::connection('mysql')
        ->table('users')
        ->get();

    foreach ($users as $user) {

        DB::connection('pgsql')
            ->table('users')
            ->insert([
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'email_verified_at' => $user->email_verified_at,
                'password' => $user->password,
                'remember_token' => $user->remember_token,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
                'role' => $user->role,
            ]);
    }

    $this->info('Users berhasil disinkronkan.');

    /*
    |--------------------------------------------------------------------------
    | BARANG
    |--------------------------------------------------------------------------
    */

    DB::connection('pgsql')->table('barang')->truncate();

    $barang = DB::connection('mysql')
        ->table('barang')
        ->get();

    foreach ($barang as $item) {

        DB::connection('pgsql')
            ->table('barang')
            ->insert([
                'id' => $item->id,
                'nama' => $item->nama,
                'kategori' => $item->kategori,
                'gambar' => $item->gambar,
                'deskripsi' => $item->deskripsi,
                'harga_jual' => $item->harga_jual,
                'harga_beli' => $item->harga_beli,
                'stok' => $item->stok,
                'created_at' => $item->created_at,
                'updated_at' => $item->updated_at,
            ]);
    }

    $this->info('Barang berhasil disinkronkan.');

    /*
    |--------------------------------------------------------------------------
    | BAHAN BAKU
    |--------------------------------------------------------------------------
    */

    DB::connection('pgsql')->table('bahan_baku')->truncate();

    $bahan = DB::connection('mysql')
        ->table('bahan_baku')
        ->get();

    foreach ($bahan as $item) {

        DB::connection('pgsql')
            ->table('bahan_baku')
            ->insert([
                'id' => $item->id,
                'kode_bahan' => $item->kode_bahan,
                'nama_bahan' => $item->nama_bahan,
                'kategori' => $item->kategori,
                'stok' => $item->stok,
                'satuan' => $item->satuan,
                'stok_minimum' => $item->stok_minimum,
                'harga_beli' => $item->harga_beli,
                'keterangan' => $item->keterangan,
                'created_at' => $item->created_at,
                'updated_at' => $item->updated_at,
            ]);
    }

    $this->info('Bahan baku berhasil disinkronkan.');

    /*
    |--------------------------------------------------------------------------
    | TRANSAKSI
    |--------------------------------------------------------------------------
    */

    DB::connection('pgsql')->table('transaksi')->truncate();

    $transaksi = DB::connection('mysql')
        ->table('transaksi')
        ->get();

    foreach ($transaksi as $trx) {

        DB::connection('pgsql')
            ->table('transaksi')
            ->insert([
                'id' => $trx->id,
                'kode_transaksi' => $trx->kode_transaksi,
                'user_id' => $trx->user_id,
                'tanggal' => $trx->tanggal,
                'tipe_transaksi' => $trx->tipe_transaksi,
                'nama_pelanggan' => $trx->nama_pelanggan,
                'no_hp' => $trx->no_hp,
                'alamat' => $trx->alamat,
                'total' => $trx->total,
                'metode_pembayaran' => $trx->metode_pembayaran,
                'status_pembayaran' => $trx->status_pembayaran,
                'status_pesanan' => $trx->status_pesanan,
                'catatan' => $trx->catatan,
                'created_at' => $trx->created_at,
                'updated_at' => $trx->updated_at,
            ]);
    }

    $this->info('Transaksi berhasil disinkronkan.');

    /*
    |--------------------------------------------------------------------------
    | DETAIL TRANSAKSI
    |--------------------------------------------------------------------------
    */

    DB::connection('pgsql')->table('detail_transaksi')->truncate();

    $detail = DB::connection('mysql')
        ->table('detail_transaksi')
        ->get();

    foreach ($detail as $item) {

        DB::connection('pgsql')
            ->table('detail_transaksi')
            ->insert([
                'id' => $item->id,
                'transaksi_id' => $item->transaksi_id,
                'barang_id' => $item->barang_id,
                'harga' => $item->harga,
                'jumlah' => $item->jumlah,
                'subtotal' => $item->subtotal,
                'created_at' => $item->created_at,
                'updated_at' => $item->updated_at,
            ]);
    }

    $this->info('Detail transaksi berhasil disinkronkan.');
DB::connection('pgsql')->statement("
    SELECT setval(
        pg_get_serial_sequence('users','id'),
        COALESCE(MAX(id),1),
        true
    ) FROM users;
");

DB::connection('pgsql')->statement("
    SELECT setval(
        pg_get_serial_sequence('barang','id'),
        COALESCE(MAX(id),1),
        true
    ) FROM barang;
");

DB::connection('pgsql')->statement("
    SELECT setval(
        pg_get_serial_sequence('bahan_baku','id'),
        COALESCE(MAX(id),1),
        true
    ) FROM bahan_baku;
");

DB::connection('pgsql')->statement("
    SELECT setval(
        pg_get_serial_sequence('transaksi','id'),
        COALESCE(MAX(id),1),
        true
    ) FROM transaksi;
");

DB::connection('pgsql')->statement("
    SELECT setval(
        pg_get_serial_sequence('detail_transaksi','id'),
        COALESCE(MAX(id),1),
        true
    ) FROM detail_transaksi;
");
    $this->info('Semua data berhasil disinkronkan.');
}
}
