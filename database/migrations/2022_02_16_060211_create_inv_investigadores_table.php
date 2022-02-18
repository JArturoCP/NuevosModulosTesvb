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
            $table->BigInteger('id_usuario');
            $table->BigInteger('id_rol');
            $table->BigInteger('id_periodo');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    
    public function down()
    {
        Schema::dropIfExists('inv_investigadores');
    }
}
