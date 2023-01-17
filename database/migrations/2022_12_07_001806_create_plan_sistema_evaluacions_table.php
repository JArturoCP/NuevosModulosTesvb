<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlanSistemaEvaluacionsTable extends Migration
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
            $table->text('factor');
            $table->text('ponderacion');
            $table->integer('eje');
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
        Schema::dropIfExists('plan_sistema_evaluacions');
    }
}
