<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddGrupoToPlanTemariosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('plan_temarios', function (Blueprint $table) {
            // Añadir la columna 'grupo' que puede ser un string o integer, dependiendo de cómo lo manejes.
            $table->string('grupo')->after('id_materia');  // O $table->integer('grupo') si es numérico.
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('plan_temarios', function (Blueprint $table) {
            // Eliminar la columna 'grupo' si se deshace la migración
            $table->dropColumn('grupo');
        });
    }
}
