<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvInstitucionesExternasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_instituciones_externas', function (Blueprint $table) {
            $table->bigIncrements('id_institucion_externa');
            $table->bigInteger('id_protocolo')->unsigned()->index();
            $table->bigInteger('id_institucion')->unsigned()->index();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_protocolo')
                ->references("id_protocolo")
                ->on("inv_protocolos")
                ->onUpdate('cascade');

            $table->foreign('id_institucion')
                ->references("id_institucion")
                ->on("inv_instituciones")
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
        Schema::dropIfExists('inv_instituciones_externas');
    }
}
