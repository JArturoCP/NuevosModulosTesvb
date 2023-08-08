<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlanDiasVacaciones extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        {
            Schema::create('plan_dias_vacaciones', function (Blueprint $table) {
                $table->id('id_vacaciones');
                $table->date('f_inicio');
                $table->date('f_final');
                $table->integer('id_periodo');
                $table->timestamps();
            });
        }
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        {
            Schema::dropIfExists('plan_dias_vacaciones');
        }
    }
}
