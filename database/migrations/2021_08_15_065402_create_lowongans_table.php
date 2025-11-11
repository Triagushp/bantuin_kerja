<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLowongansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lowongans', function (Blueprint $table) {
            $table->id();
            $table->string('id_perusahaan');
            $table->string('nama');
            $table->bigInteger('jumlah');
            $table->string('kode');
            $table->date('valid');
            $table->string('tipe');
            $table->string('lulusan');
            $table->string('jurusan');
            $table->string('level_pekerjaan');
            $table->string('keterangan');
            $table->integer('status');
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
        Schema::dropIfExists('lowongans');
    }
}
