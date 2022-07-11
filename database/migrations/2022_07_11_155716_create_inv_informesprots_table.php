<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvInformesprotsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_informesprots', function (Blueprint $table) {
            $table->BigInteger('id_informeprot')->unsigned()->index();
            $table->bigInteger('id_protocolo')->unsigned()->index();
            $table->bigInteger('id_informe')->unsigned()->index();
            $table->date("fecha");
            $table->string('comentario', 250);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_protocolo')
                    ->references('id_protocolo')
                    ->on('inv_protocolos')
                    ->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_informe')
                    ->references('id_informe')
                    ->on('inv_informes')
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
        Schema::dropIfExists('inv_informesprots');
    }
}
