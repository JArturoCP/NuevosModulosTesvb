<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class GnralHorarios extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gnral_horarios', function (Blueprint $table) {
            $table->bigIncrements('id_horario_profesor');
            $table->integer('id_periodo_carrera');
            $table->integer('id_personal');
            $table->string('aprobado');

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
