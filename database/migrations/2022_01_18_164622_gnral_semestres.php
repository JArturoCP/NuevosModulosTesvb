<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

<<<<<<<< HEAD:database/migrations/2022_01_18_164622_gnral_semestres.php
class GnralSemestres extends Migration
========
class CreateInvResultados extends Migration
>>>>>>>> origin/dev-investigacion:database/migrations/2022_02_05_170943_create_inv_resultados.php
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
<<<<<<<< HEAD:database/migrations/2022_01_18_164622_gnral_semestres.php
        Schema::create('gnral_semestres', function (Blueprint $table) {
            $table->bigIncrements('id_semestre');
            $table->string('descripcion');
            $table->timestamps();
========
        Schema::create('inv_resultados', function (Blueprint $table) {
            $table->bigIncrements('id_resultado');
            $table->string("descripcion_r",250);
            $table->timestamps();
            $table->softDeletes();           
>>>>>>>> origin/dev-investigacion:database/migrations/2022_02_05_170943_create_inv_resultados.php
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
<<<<<<<< HEAD:database/migrations/2022_01_18_164622_gnral_semestres.php
        //
========
        Schema::dropIfExists('inv_resultados');
>>>>>>>> origin/dev-investigacion:database/migrations/2022_02_05_170943_create_inv_resultados.php
    }
}
