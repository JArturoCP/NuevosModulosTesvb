<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterInvevaluacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inv_aspeval', function (Blueprint $table) {
            $table->BigInteger('id_evaluacion')->unsigned()->index();

            $table->foreign('id_evaluacion')
                ->references('id_evaluacion')
                ->on('inv_evaluaciones')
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
        Schema::table('inv_evaluaciones', function (Blueprint $table) {
            //
        });
    }
}
