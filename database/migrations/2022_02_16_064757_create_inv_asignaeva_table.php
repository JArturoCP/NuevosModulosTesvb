<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvAsignaevaTable extends Migration
{
    public function up()
    {
        Schema::create('inv_asignaeva', function (Blueprint $table) {
            $table->increments('id_asignaeva');
            $table->BigInteger('id_protocolo');
            $table->BigInteger('id_investigador');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    
    public function down()
    {
        Schema::dropIfExists('inv_asignaeva');
    }
}
