<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

<<<<<<<< HEAD:database/migrations/2023_06_07_005722_create_gnral_ejes_table.php
class CreateGnralEjesTable extends Migration
========
class CreateInvTiposTable extends Migration
>>>>>>>> origin/dev-investigacion:database/migrations/2022_02_05_192603_create_inv_tipos_table.php
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
<<<<<<<< HEAD:database/migrations/2023_06_07_005722_create_gnral_ejes_table.php
        Schema::create('gnral_ejes', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion')->unique();
========
        Schema::create('inv_tipos', function (Blueprint $table) {
            $table->bigIncrements('id_tipo');
            $table->string('descripcion', 250);
>>>>>>>> origin/dev-investigacion:database/migrations/2022_02_05_192603_create_inv_tipos_table.php
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
<<<<<<<< HEAD:database/migrations/2023_06_07_005722_create_gnral_ejes_table.php
        Schema::dropIfExists('gnral_ejes');
========
        Schema::dropIfExists('inv_tipos');
>>>>>>>> origin/dev-investigacion:database/migrations/2022_02_05_192603_create_inv_tipos_table.php
    }
}
