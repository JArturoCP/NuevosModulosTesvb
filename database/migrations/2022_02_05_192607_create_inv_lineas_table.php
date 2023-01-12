<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvLineasTable extends Migration
{

    public function up()
    {
        Schema::create('inv_lineas', function (Blueprint $table) {
            $table->bigIncrements('id_linea');
            $table->biginteger("id_carrera");
            $table->string("clave_linea",30);
            $table->string("descripcion_l",250);
            $table->timestamps();
            $table->softDeletes();
        });
    }


    public function down()
    {
        Schema::dropIfExists('invLineas');
    }
}
