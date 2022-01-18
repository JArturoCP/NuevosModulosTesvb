<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class GnralMaterias extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gnral_materias', function (Blueprint $table) {
            $table->bigIncrements('id_materia');
            $table->string('nombre');
            $table->string('clave');
            $table->integer('hrs_practicas');
            $table->integer('hrs_teoria');
            $table->integer('id_reticula');
            $table->integer('id_semestre');
            $table->integer('creditos');
            $table->integer('unidades');
            $table->integer('especial');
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
