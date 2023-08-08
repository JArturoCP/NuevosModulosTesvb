<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvValoresTable extends Migration
{

    public function up()
    {
        Schema::create('inv_valores', function (Blueprint $table) {
            $table->bigIncrements('id_valor');
            $table->string('descripcion_v', 250);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('inv_valores');
    }
}
