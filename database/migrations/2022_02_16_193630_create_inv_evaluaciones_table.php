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
            $table->BigInteger('id_asignaeva');
            $table->BigInteger('id_protocolo');
            $table->date("fecha");
            $table->BigInteger('id_resultado');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('inv_evaluaciones');
    }
}
