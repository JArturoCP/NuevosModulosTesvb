<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvInvestigadoresTable extends Migration
{

    public function up()
    {
        Schema::create('inv_investigadores', function (Blueprint $table) 
        {
            $table->increments('id_investigador');
            $table->integer('id_usuario');
            $table->integer('id_rol');
            $table->integer('id_periodo');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('inv_investigadores');
    }
}
