<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PlanEncabezadoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('plan_encabezado', function (Blueprint $table) {
            $table->bigIncrements('id_encabezado');
            $table->integer('id_carrera');
            $table->integer('id_periodo');
            $table->integer('id_temario');
            $table->integer('grupo');
            $table->integer('id_personal');
            $table->date('f_inicioPlan');
            $table->date('f_finPlan');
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
