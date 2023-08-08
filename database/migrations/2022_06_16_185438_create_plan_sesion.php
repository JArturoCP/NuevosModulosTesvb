<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlanSesion extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('plan_sesion', function (Blueprint $table) {
            $table->bigIncrements('id_tema_sesion');
            $table->integer('numero_sesion');
            $table->integer('id_unidad');
            $table->integer('id_secuencia');
            $table->integer('id_fechas_laborales');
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
        Schema::dropIfExists('plan_sesion');
    }
}
