<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class GnralAnalisisCon extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gnral_analisis_con',function (Blueprint $table) {
            $table->bigIncrements('id_analisis');
            $table->integer('num_estudiantes');
            $table->integer('estudiantes_hombres');
            $table->integer('estudiantes_mujeres');
            $table->integer('estudiantes_repeticion');
            $table->integer('estudiantes_especial');
            $table->integer('estudiantes_discapacidad');
            $table->string('tipo_discapacidad');
            $table->string('resul_evaluacion_diag');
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
