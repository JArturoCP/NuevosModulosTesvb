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
            $table->integer('id_protocolo');
            $table->integer('id_productoe');
            $table->date("fecha");
            
        });
    }

    
    public function down()
    {
        Schema::dropIfExists('inv_protprod');
    }
}
