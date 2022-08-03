<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvCategoriasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_categorias', function (Blueprint $table) {
            $table->bigIncrements('id_categoria');
            $table->bigInteger('id_tipo')->unsigned()->index();
            $table->string('descripcion', 250);
            $table->timestamps();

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
        Schema::dropIfExists('inv_categorias');
    }
}
