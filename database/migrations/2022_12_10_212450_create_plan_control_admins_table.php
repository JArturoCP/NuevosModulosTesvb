<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlanControlAdminsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('plan_control_admins', function (Blueprint $table) {
            $table->id('id_control_admin');
            $table->integer('id_unidad');
            $table->integer('grupo');
            $table->date('fecha_evaluacion');
            $table->date('fecha_revision');
            $table->date('fecha_entrega');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('plan_control_admins');
    }
}
