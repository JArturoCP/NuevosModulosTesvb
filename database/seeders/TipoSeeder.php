<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;

use Illuminate\Database\Seeder;

class TipoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //id_tipo = 1
        DB::table('inv_tipos')->insert([
            'descripcion' => 'Protocolo',
        ]);
        //id_tipo = 2
        DB::table('inv_tipos')->insert([
            'descripcion' => 'Informe trimestral',
        ]);
        //id_tipo = 3
        DB::table('inv_tipos')->insert([
            'descripcion' => 'Informe final',
        ]);
    }
}
