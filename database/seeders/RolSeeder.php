<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;

use Illuminate\Database\Seeder;

class RolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //rol_id = 1
        DB::table('inv_roles')->insert([
            'descripcion_r' => 'Jefe de Departamento ',
        ]);
        //rol_id = 2
        DB::table('inv_roles')->insert([
            'descripcion_r' => 'Comite Investigación',
        ]);
        //rol_id = 3
        DB::table('inv_roles')->insert([
            'descripcion_r' => 'Investigador',
        ]);
    }
}
