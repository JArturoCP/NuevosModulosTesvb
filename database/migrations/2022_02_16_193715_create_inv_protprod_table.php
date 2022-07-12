<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvProtprodTable extends Migration
{
    
    public function up()
    {
        Schema::create('inv_protprod', function (Blueprint $table) {
            $table->bigIncrements('id_protprod');
            $table->BigInteger('id_protocolo')->unsigned()->index();
            $table->BigInteger('id_productoe')->unsigned()->index();
            $table->date("fecha");
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_protocolo')
                    ->references('id_protocolo')
                    ->on('inv_protocolos')
                    ->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_productoe')
                    ->references('id_productose')
                    ->on('inv_productose')
                    ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    
    public function down()
    {
        Schema::dropIfExists('invProtprod');
    }
}
