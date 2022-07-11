<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvEvidenciasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_evidencias', function (Blueprint $table) {
            $table->bigIncrements('id_evidencia');
            $table->string("descripcion_ev",250);
            $table->bigInteger("id_productose")->unsigned()->index();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_productose')
                    ->references("id_productose")
                    ->on("inv_productose")
                    ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inv_evidencias');
    }
}
