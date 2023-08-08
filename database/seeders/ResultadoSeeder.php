<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class ResultadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //id_resultado = 1
        DB::table('inv_resultados')->insert([
            'descripcion_r' => 'Aceptado',
        ]);
        //id_resultado = 1
        DB::table('inv_resultados')->insert([
            'descripcion_r' => 'Aceptado con cambios',
        ]);
        //id_resultado = 1
        DB::table('inv_resultados')->insert([
            'descripcion_r' => 'Rechazado',
        ]);
    }
}
