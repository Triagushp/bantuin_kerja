<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDataDiriTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('data_diri', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi');
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('tempat_lahir');
            $table->date('tgl_lahir');
            $table->string('telp');
            $table->string('ktp')->unique();
            $table->string('agama');
            $table->string('jenis');
            $table->string('jurusan');
            $table->string('sekolah');
            $table->string('foto_diri');
            $table->string('foto_ktp');
            $table->string('cv');
            $table->string('kartu_kuning')->nullable();
            $table->string('bukti_vaksin')->nullable();
            $table->string('skck')->nullable();
            $table->text('resume');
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
        Schema::dropIfExists('data_diri');
    }
}
