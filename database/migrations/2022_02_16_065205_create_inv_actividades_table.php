<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvActividadesTable extends Migration
{
   
    public function up()
    {
        Schema::create('inv_actividades', function (Blueprint $table) {
            $table->increments('id_actividad');
            $table->integer('id_protocolo');
            $table->string('descripcion', 250);
            $table->date('F_inicial');
            $table->date('F_fin');
            $table->double('monto_solicitado', 8 , 2);

            $table->timestamps();
        });
    }

    
    public function down()
    {
        Schema::dropIfExists('inv_actividades');
    }
}
