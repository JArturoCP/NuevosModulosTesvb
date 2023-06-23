<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PlanSistemaEvaluacion extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('plan_sistema_evaluacion', function (Blueprint $table) {
            $table->bigIncrements('id_sistema_evaluacion');
            $table->integer('id_unidad');
            $table->text('grupo');
            $table->integer('id_factor')->nullable();
            $table->text('ponderacion');
            $table->integer('id_eje');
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
        Schema::dropIfExists('plan_sistema_evaluacion');
    }


}
