<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvInvestigadorEstudianteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_investigador_estudiante', function (Blueprint $table) {
            $table->bigIncrements('id_inv_estu');
            $table->BigInteger('id_protocolo')->unsigned()->index();
            $table->bigInteger('id_usuario')->unsigned()->index();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_protocolo')
                ->references("id_protocolo")
                ->on("inv_protocolos")
                ->onUpdate('cascade');

            $table->foreign('id_usuario')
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
        Schema::dropIfExists('inv_investigador_estudiante');
    }
}
