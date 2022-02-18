<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvProtprodTable extends Migration
{
    
    public function up()
    {
        Schema::create('inv_protprod', function (Blueprint $table) {
            $table->increments('id_protprod');
            $table->BigInteger('id_protocolo');
            $table->BigInteger('id_productoe');
            $table->date("fecha");
            $table->timestamps();
            $table->softDeletes();

        });
    }

    
    public function down()
    {
        Schema::dropIfExists('inv_protprod');
    }
}
