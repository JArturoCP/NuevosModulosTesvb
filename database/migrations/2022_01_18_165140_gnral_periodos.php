<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class GnralPeriodos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gnral_periodos', function (Blueprint $table) {
            $table->bigIncrements('id_periodo');
            $table->string('periodo');
            $table->date('fecha_inicio');
            $table->date('fecha_termino');
            $table->string('cliclo');
            $table->integer('year');
            $table->string('siglas');
            $table->integer('estado');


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
