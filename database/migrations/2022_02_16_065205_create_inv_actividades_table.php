<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvActividadesTable extends Migration
{
    public function up()
    {
        Schema::create('inv_actividades', function (Blueprint $table) {
            $table->bigIncrements('id_actividad');
            $table->bigInteger('id_protocolo')->unsigned()->index();
            $table->bigInteger('id_informe')->unsigned()->index();
            $table->string('descripcion', 250);
            $table->date('f_inicial');
            $table->date('f_final');
            $table->double('monto_solicitado', 8 , 2);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_protocolo')
                    ->references("id_protocolo")
                    ->on("inv_protocolos")
                    ->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_informe')
                    ->references("id_informe")
                    ->on("inv_informes")
                    ->onDelete('cascade')->onUpdate('cascade');

        });
    }
    
    public function down()
    {
        Schema::dropIfExists('inv_actividades');
    }
}
