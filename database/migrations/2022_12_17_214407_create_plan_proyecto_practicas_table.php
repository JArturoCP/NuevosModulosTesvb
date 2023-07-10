<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlanProyectoPracticasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('plan_proyecto_practicas', function (Blueprint $table) {
            $table->id('id_plan_proyecto_practica');
            $table->integer('id_unidad');
            $table->integer('grupo');
            $table->text('Descripcion_p');
            $table->integer('ponderacion');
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
        Schema::dropIfExists('plan_proyecto_practicas');
    }
}
