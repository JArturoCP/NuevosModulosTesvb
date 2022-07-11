<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvAspectosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_aspectos', function (Blueprint $table) {
            $table->bigIncrements('id_aspecto');
            $table->string("descripcion_a",250);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return voa
     * 
     * 
     */
    public function down()
    {
        Schema::dropIfExists('inv_aspectos');
    }
}
