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
        //id_rol = 1
        DB::table('inv_roles')->insert([
            'descripcion_r' => 'Jefe de Departamento',
        ]);
        //id_rol = 2
        DB::table('inv_roles')->insert([
            'descripcion_r' => 'Comite Investigación',
        ]);
        //id_rol = 3
        DB::table('inv_roles')->insert([
            'descripcion_r' => 'Responsable Investigador',
        ]);
        //id_rol = 4
        DB::table('inv_roles')->insert([
            'descripcion_r' => 'Estudiante Investigador',
        ]);
        //id_rol = 5
        DB::table('inv_roles')->insert([
            'descripcion_r' => 'Docente Investigador',
        ]);
        //id_rol = 6
        DB::table('inv_roles')->insert([
            'descripcion_r' => 'Externo Investigador',
        ]);

    }
}
