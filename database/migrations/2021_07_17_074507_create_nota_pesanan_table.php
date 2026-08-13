<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotaPesananTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('nota_pesanan', function (Blueprint $table) {
            $table->id();

            $table->string('no_transaksi', 21);
            $table->foreignId('id_menu')->constrained('menu')->onUpdate('cascade')->onDelete('cascade');
            
            $table->integer('jumlah_pesanan');
            $table->double('harga_satuan');
            $table->double('harga_pesanan');

            $table->foreign('no_transaksi')->references('no_transaksi')->on('laporan_transaksi');
            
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
        Schema::dropIfExists('nota_pesanan');
    }
}
