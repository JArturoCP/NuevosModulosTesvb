<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArchivosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('plan_archivos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // Nombre del archivo
            $table->string('ruta');   // Ruta donde se almacenó el archivo
            $table->timestamps();     // Timestamps (created_at, updated_at)
        });
    }



    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('archivos');
    }
}
