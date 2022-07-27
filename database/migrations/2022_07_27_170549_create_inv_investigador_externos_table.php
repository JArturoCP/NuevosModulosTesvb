<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvInvestigadorExternosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_investigadoresexternos', function (Blueprint $table) {
            $table->bigIncrements('id_invesigadorexterno');
            $table->integer('tipo_usuario')->default('0')->unsigned();
            $table->string('nombre', 250);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tipo_usuario')
                    ->references("id")
                    ->on("users")
                    ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inv_investigadoresexternos');
    }
}
