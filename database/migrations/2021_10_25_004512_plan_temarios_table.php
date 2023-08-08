<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

<<<<<<<< HEAD:database/migrations/2021_10_25_004512_plan_temarios_table.php
class PlanTemariosTable extends Migration
========
class CreateInvInstitucionesTable extends Migration
>>>>>>>> origin/dev-investigacion:database/migrations/2023_07_21_175647_create_inv_instituciones_table.php
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
<<<<<<<< HEAD:database/migrations/2021_10_25_004512_plan_temarios_table.php
        Schema::create('plan_temarios', function (Blueprint $table) {
            $table->bigIncrements('id_temario');

            $table->integer('id_materia');
            $table->text('competencia_d');
            $table->text('enlace');
            $table->text('fuentes_i');
========
        Schema::create('inv_instituciones',function(Blueprint$table){
            $table->bigIncrements('id_institucion');
            $table->string('desc_institucion',250);
>>>>>>>> origin/dev-investigacion:database/migrations/2023_07_21_175647_create_inv_instituciones_table.php
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
<<<<<<<< HEAD:database/migrations/2021_10_25_004512_plan_temarios_table.php
        //
========
        Schema::dropIfExists('inv_instituciones');
>>>>>>>> origin/dev-investigacion:database/migrations/2023_07_21_175647_create_inv_instituciones_table.php
    }
}
