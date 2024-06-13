<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDiscapacidadDescripcionesTable extends Migration
{
    public function up()
    {
        Schema::create('plandiscapacidad_descripciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_temario');
            $table->text('descripcion');
            $table->timestamps();

            $table->foreign('id_temario')->references('id_temario')->on('plan_temarios')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('discapacidad_descripciones');
    }
}
