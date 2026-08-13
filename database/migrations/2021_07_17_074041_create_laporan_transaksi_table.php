<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLaporanTransaksiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('laporan_transaksi', function (Blueprint $table) {
            $table->string('no_transaksi', 21)->primary();

            $table->string('nip', 8);
            
            $table->string('nama_pelanggan');
            $table->integer('no_meja');
            $table->double('harga_bayar');
            $table->double('harga_kembalian');
            $table->double('total_harga');
            $table->enum('status', ['waiting', 'void', 'in progress', 'paid']);
            $table->json('history');

            $table->foreign('nip')->references('nip')->on('pegawai');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('laporan_transaksi');
    }
}
