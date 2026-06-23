<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlanPdfValidacionsTable extends Migration
{
    public function up()
    {
        Schema::create('plan_pdf_validaciones', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('pdf_id')->nullable()->index();
            $table->unsignedBigInteger('id_plan_encabezado')->nullable()->index();
            $table->unsignedBigInteger('id_materia')->nullable()->index();
            $table->string('grupo', 20)->nullable()->index();

            /*
             * 1 = Enviada / pendiente
             * 2 = Aceptada
             * 3 = En corrección
             * 4 = Rechazada
             */
            $table->unsignedTinyInteger('estado_anterior')->nullable();
            $table->unsignedTinyInteger('estado_nuevo');

            $table->text('comentario')->nullable();

            /*
             * Usuario que realizó la validación.
             * Normalmente será el jefe de división.
             */
            $table->unsignedBigInteger('id_usuario')->nullable()->index();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('plan_pdf_validaciones');
    }
}
