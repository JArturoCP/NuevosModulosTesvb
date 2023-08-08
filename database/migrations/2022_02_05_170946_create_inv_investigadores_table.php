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
            $table->bigIncrements('id_investigador');
            $table->integer('id_periodo')->index();
            //$table->biginteger('id_rol')->unsigned();
            $table->bigInteger('id_usuario')->unsigned();
            $table->timestamps();
            $table->softDeletes();


        });
    }


    public function down()
    {
        Schema::dropIfExists('inv_investigadores');
    }
}
