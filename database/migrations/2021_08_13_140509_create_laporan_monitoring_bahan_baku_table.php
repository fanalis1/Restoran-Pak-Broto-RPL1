<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLaporanMonitoringBahanBakuTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('laporan_monitoring_bahan_baku', function (Blueprint $table) {
            $table->id();

            $table->string('nip', 8);
            $table->string('file');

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
        Schema::dropIfExists('laporan_monitoring_bahan_baku');
    }
}
