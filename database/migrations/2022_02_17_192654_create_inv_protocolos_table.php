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
            $table->increments('id_protocolo');
            $table->text("titulo");
            $table->text("resumen");
            $table->date("f_inicio");
            $table->date("f_fin");
            $table->biginteger("id_linea");
            $table->string("archivo_pdf",250);
            $table->biginteger("id_investigador");
            $table->string("clave_registro",250);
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
        Schema::dropIfExists('inv_protocolos');
    }
}
