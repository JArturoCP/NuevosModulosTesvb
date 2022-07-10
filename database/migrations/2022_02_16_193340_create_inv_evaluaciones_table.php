<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvEvaluacionesTable extends Migration
{
    
    public function up()
    {
        Schema::create('inv_evaluaciones', function (Blueprint $table) {
            $table->bigIncrements('id_evaluacion');
            $table->BigInteger('id_asignaeva')->unsigned()->index();
            $table->BigInteger('id_protocolo')->unsigned()->index();
            $table->date("fecha");
            $table->BigInteger('id_resultado')->unsigned()->index();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_protocolo')
                    ->references('id_protocolo')
                    ->on('inv_protocolos')
                    ->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_resultado')
                    ->references('id_resultado')
                    ->on('inv_resultados')
                    ->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_asignaeva')
                    ->references('id_asignaeva')
                    ->on('inv_asignaeva')
                    ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('inv_evaluaciones');
    }
}
