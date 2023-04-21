<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class SeederTPermisos extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permisos =[
            //Ver:
            'Ver-Días-No-laborables',
            'Ver-Estrategias',
            'Ver-Plan_Control_Administrativo',
            'Ver-Plan_Encabezado',
            'Ver-Plan_Estrategia',
            'Ver-Plan_Producto',
            'Ver-Plan_Secuencia_Didáctica',
            'Ver-Plan_Subtema',
            'Ver-Plan_Temario',
            'Ver-Plan_Unidad',
            'Ver-Proyecto_Práctica',
            'Ver-Retícula',
            'Ver-Rol',
            'Ver-Usuario',
            'Ver-Planeacion',
        //Crear:
            'Crear-Días-No-laborables',
            'Crear-Estrategias',
            'Crear-Plan_Control_Administrativo',
            'Crear-Plan_Encabezado',
            'Crear-Plan_Estrategia',
            'Crear-Plan_Producto',
            'Crear-Plan_Secuencia_Didáctica',
            'Crear-Plan_Subtema',
            'Crear-Plan_Temario',
            'Crear-Plan_Unidad',
            'Crear-Proyecto_Práctica',
            'Crear-Retícula',
            'Crear-Rol',
            'Crear-Usuario',
            'Crear-Planeacion',
        //Editar:
            'Editar-Días-No-laborables',
            'Editar-Estrategias',
            'Editar-Plan_Control_Administrativo',
            'Editar-Plan_Encabezado',
            'Editar-Plan_Estrategia',
            'Editar-Plan_Producto',
            'Editar-Plan_Secuencia_Didáctica',
            'Editar-Plan_Subtema',
            'Editar-Plan_Temario',
            'Editar-Plan_Unidad',
            'Editar-Proyecto_Práctica',
            'Editar-Retícula',
            'Editar-Rol',
            'Editar-Usuario',
            'Editar-Planeacion',
        //Eliminar:
            'Borrar-Días-No-laborables',
            'Borrar-Estrategias',
            'Borrar-Plan_Control_Administrativo',
            'Borrar-Plan_Encabezado',
            'Borrar-Plan_Estrategia',
            'Borrar-Plan_Producto',
            'Borrar-Plan_Secuencia_Didáctica',
            'Borrar-Plan_Subtema',
            'Borrar-Plan_Temario',
            'Borrar-Plan_Unidad',
            'Borrar-Proyecto_Práctica',
            'Borrar-Retícula',
            'Borrar-Rol',
            'Borrar-Usuario',
            'Borrar-Planeacion',
        ];

        foreach($permisos as $permiso){
            Permission::create(['name'=>$permiso]);
}
    }
}
