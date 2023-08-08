<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvInformesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_informes', function (Blueprint $table) {
            $table->bigIncrements('id_informe');
            $table->bigInteger('id_tipo')->unsigned()->index();
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->timestamps();
            $table->string('descripcion')->nullable();

            $table->foreign('id_tipo')
                    ->references("id_tipo")
                    ->on("inv_tipos");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('informes');
    }
}
