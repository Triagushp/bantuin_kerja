<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProfilModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('profil_models', function (Blueprint $table) {
            $table->id();
            $table->string('nama_dinas');
            $table->string('logo')->nullable();
            $table->string('poster')->nullable();
            $table->string('video')->nullable();
            $table->string('alamat');
            $table->string('email');
            $table->string('wa');
            $table->string('telp');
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
        Schema::dropIfExists('profil_models');
    }
}
