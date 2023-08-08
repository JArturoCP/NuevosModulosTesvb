<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PlanSecuenciaDidacticaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('plan_secuencia_didactica', function (Blueprint $table) {
            $table->bigIncrements('id_secuencia');
            $table->integer('id_encabezado');
            $table->integer('id_unidad');
            $table->integer('horas_teoria');
            $table->integer('horas_practica');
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
