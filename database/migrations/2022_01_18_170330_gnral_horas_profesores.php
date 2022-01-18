<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class GnralHorasProfesores extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gnral_horas_profesores', function (Blueprint $table) {
            $table->bigIncrements('id_hrs_profesor');
            $table->integer('id_horario_profesor');
            $table->integer('grupo');
            $table->integer('id_materia_perfil');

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
