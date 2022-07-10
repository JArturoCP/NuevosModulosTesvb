<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvAsignaevaTable extends Migration
{
    public function up()
    {
        Schema::create('inv_asignaeva', function (Blueprint $table) {
            $table->bigIncrements('id_asignaeva');
            $table->BigInteger('id_protocolo')->unsigned()->index();
            $table->BigInteger('id_investigador')->unsigned()->index();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_protocolo')
                    ->references('id_protocolo')
                    ->on('inv_protocolos')
                    ->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_investigador')
                    ->references('id_investigador')
                    ->on('inv_investigadores')
                    ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    
    public function down()
    {
        Schema::dropIfExists('inv_asignaeva');
    }
}
