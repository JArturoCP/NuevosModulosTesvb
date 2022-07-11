<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvInformesfinalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_informesfinales', function (Blueprint $table) {
            $table->BigInteger('id_informefinal')->unsigned()->index();
            $table->bigInteger('id_protocolo')->unsigned()->index();
            $table->date("fecha");
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_protocolo')
                    ->references('id_protocolo')
                    ->on('inv_protocolos')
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
        Schema::dropIfExists('inv_informesfinales');
    }
}
