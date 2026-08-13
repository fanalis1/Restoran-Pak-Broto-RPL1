<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResepTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('resep', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_menu')->constrained('menu')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('id_bahan_baku')->constrained('bahan_baku')->onUpdate('cascade')->onDelete('cascade');

            $table->double('takaran');
            $table->string('satuan_takaran');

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
        Schema::dropIfExists('resep');
    }
}
