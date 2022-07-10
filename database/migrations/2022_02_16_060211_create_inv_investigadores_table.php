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
            $table->integer('id_usuario')->default('0')->unsigned();
            $table->biginteger('id_rol')->unsigned();
            $table->integer('id_periodo')->index();
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('id_usuario')
                    ->references('id')
                    ->on('users')
                    ->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_rol')
                    ->references('id_rol')
                    ->on('inv_roles')
                    ->onDelete('cascade')->onUpdate('cascade');
            // $table->foreign('id_periodo')
            //         ->references('id_periodo')
            //         ->on('gnral_periodos')
            //         ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    
    public function down()
    {
        Schema::dropIfExists('inv_investigadores');
    }
}
