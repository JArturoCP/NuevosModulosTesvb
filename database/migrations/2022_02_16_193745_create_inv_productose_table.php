<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvProductoseTable extends Migration
{
    
    public function up()
    {
        Schema::create('inv_productose', function (Blueprint $table) {
            $table->increments('id_productose');
            $table->string('descripcion_pe', 250);
        });
    }

    
    public function down()
    {
        Schema::dropIfExists('inv_productose');
    }
}
