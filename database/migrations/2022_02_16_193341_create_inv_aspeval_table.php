<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvAspevalTable extends Migration
{
    
    public function up()
    {
        Schema::create('inv_aspeval', function (Blueprint $table) {
            $table->bigIncrements('id_aspeval');
            $table->BigInteger('id_asignaeva')->unsigned()->index();
            $table->BigInteger('id_aspecto')->unsigned()->index();
            $table->BigInteger('id_valor')->unsigned()->index();
            $table->text("comentario");
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_asignaeva')
                    ->references('id_asignaeva')
                    ->on('inv_asignaeva')
                    ->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_aspecto')
                    ->references('id_aspecto')
                    ->on('inv_aspectos')
                    ->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_valor')
                    ->references('id_valor')
                    ->on('inv_valores')
                    ->onDelete('cascade')->onUpdate('cascade');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('inv_aspeval');
    }
}
