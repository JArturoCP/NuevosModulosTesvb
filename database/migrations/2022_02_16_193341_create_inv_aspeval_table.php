<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvAspevalTable extends Migration
{
    
    public function up()
    {
        Schema::create('inv_aspeval', function (Blueprint $table) {
            $table->increments('id_aspeval');
            $table->integer('id_evaluacion');
            $table->integer('id_aspecto');
            $table->integer('id_valor');
            $table->text("comentario");
        });
    }

    
    public function down()
    {
        Schema::dropIfExists('inv_aspeval');
    }
}
