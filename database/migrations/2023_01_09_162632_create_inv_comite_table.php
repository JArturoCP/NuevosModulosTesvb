<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvComiteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_comite', function (Blueprint $table) {
            $table->bigIncrements('id_comite');
            $table->bigInteger('id_investigador')->unsigned()->index();
            $table->date("vigencia_inicio");
            $table->date("vigencia_fin");
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_investigador')
                ->references("id_investigador")
                ->on("inv_investigadores")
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
        Schema::dropIfExists('inv_comite');
    }
}
