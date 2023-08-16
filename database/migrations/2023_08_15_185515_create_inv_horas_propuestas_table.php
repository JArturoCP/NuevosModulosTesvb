<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHorasPropuestasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_horas_propuestas', function (Blueprint $table) {
            $table->bigIncrements('id_horasP');
            $table->bigInteger('id_investigador');
            $table->bigInteger('id_periodo');
            $table->bigInteger('cantidad_horas');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_investigador')
                ->references("id_investigador")
                ->on("inv_investigadores")
                ->onUpdate('cascade');

            $table->foreign('id_periodo')
                ->references("id_periodo")
                ->on("gnral_periodos")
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
        Schema::dropIfExists('horas__propuestas');
    }
}
