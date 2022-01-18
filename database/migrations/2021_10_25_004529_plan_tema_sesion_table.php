<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PlanTemaSesionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('plan_tema_sesion', function (Blueprint $table) {
            $table->bigIncrements('id_tema_sesion');
            $table->integer('id_unidad');
            $table->integer('id_secuencia');
            $table->integer('numero_sesion');
            $table->integer('id_estrategia');
            $table->integer('id_productos');
            $table->integer('id_fechaslaborales');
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
