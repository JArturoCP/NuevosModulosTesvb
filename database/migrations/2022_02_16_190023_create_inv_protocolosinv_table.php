<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvProtocolosinvTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_protocolosinvs', function (Blueprint $table) {
            $table->bigIncrements('id_protocoloinv');
            $table->BigInteger('id_protocolo')->unsigned()->index();
            $table->BigInteger('id_investigador')->unsigned()->index();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_protocolo')
                    ->references('id_protocolo')
                    ->on('inv_protocolos')
                    ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('id_investigador')
                    ->references('id_investigador')
                    ->on('inv_investigadores')
                    ->onUpdate('cascade')->onDelete('cascade');
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inv_protocolosinv');
    }
}
