<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlanResDiagnosticoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('plan_res_diagnostico', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_temario');
            $table->string('grupo');
            $table->text('descripcion');
            $table->timestamps();

            $table->foreign('id_temario')->references('id_temario')->on('plan_temarios')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('plan_res_diagnostico');
    }
}
