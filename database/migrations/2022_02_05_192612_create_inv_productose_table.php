<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvProductoseTable extends Migration
{
    
    public function up()
    {
        Schema::create('inv_productose', function (Blueprint $table) {
            $table->bigIncrements('id_productose');
            $table->string('descripcion_pe', 250);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    
    public function down()
    {
        Schema::dropIfExists('inv_productose');
    }
}
