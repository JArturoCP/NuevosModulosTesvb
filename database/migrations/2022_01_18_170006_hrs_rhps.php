<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class HrsRhps extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hrs_rhps', function (Blueprint $table) {
            $table->bigIncrements('id_hrps');
            $table->integer('id_hrs_profesor');
            $table->integer('id_semana');
            $table->integer('id_cargo');
            $table->integer('id_aula');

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
        //
    }
}
