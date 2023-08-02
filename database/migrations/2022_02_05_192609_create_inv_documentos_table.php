<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvDocumentosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_documentos', function (Blueprint $table) {
            $table->bigIncrements('id_documento');
            $table->integer('propietario_id')->nullable()->unsigned();
            $table->string('propietario_type');
            $table->string('nombre',255);
            $table->string('mime')->nullable();
            $table->integer('size')->unsigned()->nullable();
            $table->string('extension', 10)->nullable();
            $table->string('ruta')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inv_documentos');
    }
}
