<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class HrsAulas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hrs_aulas', function (Blueprint $table) {
            $table->bigIncrements('id_aula');
            $table->integer('id_carrera');
            $table->string('nombre');
            $table->integer('id_edificio');
            $table->integer('comp');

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
