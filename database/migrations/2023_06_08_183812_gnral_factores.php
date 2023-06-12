<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class GnralFactores extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gnral_factores', function (Blueprint $table) {
            $table->bigIncrements('id_factor');
            $table->string('desc_factor');
<<<<<<< HEAD:database/migrations/2023_06_08_183812_gnral_factores.php
            $table->integer('id_eje')->nullable();
=======
            $table->integer('id_eje')->nullable(); // Agregar ->nullable()
>>>>>>> e04025e618224b1a5c16df1e851db24a271b20a1:database/migrations/2023_06_07_163114_gnral_factores.php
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
        //
    }
}
