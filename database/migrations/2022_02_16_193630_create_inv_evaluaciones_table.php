<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvEvaluacionesTable extends Migration
{
    
    public function up()
    {
        Schema::create('inv_evaluaciones', function (Blueprint $table) {
            $table->increments('id_evaluacion');
            $table->integer('id_asigna');
            $table->integer('id_protocolo');
            $table->date("fecha_inicio");
            $table->integer('id_resultado');
        });
    }

    public function down()
    {
        Schema::dropIfExists('inv_evaluaciones');
    }
}
