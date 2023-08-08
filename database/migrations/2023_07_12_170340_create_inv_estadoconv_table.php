<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

<<<<<<<< HEAD:database/migrations/2022_06_22_174203_alter_plan_sesion.php
class AlterPlanSesion extends Migration
========
class CreateInvEstadoconvTable extends Migration
>>>>>>>> origin/dev-investigacion:database/migrations/2023_07_12_170340_create_inv_estadoconv_table.php
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
<<<<<<<< HEAD:database/migrations/2022_06_22_174203_alter_plan_sesion.php
        Schema::table('plan_sesion', function (Blueprint $table) {
            $table->dropColumn(['id_fechas_laborales', 'id_unidad']);
            $table->date('fecha_laboral');
========
        Schema::create('inv_estadoconv', function (Blueprint $table) {

            $table->bigIncrements('id_estado');
            $table->string('desc_estado',250);
            $table->timestamps();
            $table->softDeletes();
>>>>>>>> origin/dev-investigacion:database/migrations/2023_07_12_170340_create_inv_estadoconv_table.php
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
<<<<<<<< HEAD:database/migrations/2022_06_22_174203_alter_plan_sesion.php
        //
========
        Schema::dropIfExists('inv_estadoconv');
>>>>>>>> origin/dev-investigacion:database/migrations/2023_07_12_170340_create_inv_estadoconv_table.php
    }
}
