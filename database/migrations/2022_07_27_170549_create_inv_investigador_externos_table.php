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
            $table->bigIncrements('id_investigadorexterno');
            $table->bigInteger('id_protocolo')->unsigned()->index();
            $table->string('id_institucion', 250);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_protocolo')
                    ->references("id_protocolo")
                    ->on("inv_protocolos")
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
