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
            $table->BigInteger('id_evaluacion');
            $table->BigInteger('id_aspecto');
            $table->BigInteger('id_valor');
            $table->text("comentario");
            $table->timestamps();
            $table->softDeletes();
        });
    }
///id big integer 
    
    public function down()
    {
        Schema::dropIfExists('inv_aspeval');
    }
}
