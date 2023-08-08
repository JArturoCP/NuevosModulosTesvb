<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvProtocolosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_protocolos', function (Blueprint $table) {
            $table->bigIncrements('id_protocolo');
            $table->biginteger("id_investigador")->unsigned()->index();
            $table->biginteger("id_convocatoria")->unsigned()->index();
            $table->biginteger("id_linea")->unsigned()->index();
            $table->text("titulo");
            $table->text("resumen");
            $table->date("f_inicio");
            $table->date("f_fin");
            $table->string("clave_registro",250)->nullable();
            $table->boolean('estado')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_investigador')
                    ->references("id_investigador")
                    ->on("inv_investigadores")
                    ->onUpdate('cascade');
            $table->foreign('id_linea')
                    ->references("id_linea")
                    ->on("inv_lineas")
                    ->onUpdate('cascade');
            $table->foreign('id_convocatoria')
                    ->references("id_convocatoria")
                    ->on("inv_convocatorias")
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
        Schema::dropIfExists('inv_protocolos');
    }
}
