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
            //Ver planeaciones:
            'Ver-Días-No-laborables',
            'Ver-Estrategias',
            'Ver-Ejes',
            'Ver-Fechas',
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
            'Ver-Vista_Administrador',
            'Ver-Catalogo_Planeaciones',

            //Ver Investigacion:
            'Ver-Actividad',
            'Ver-Asignacion',
            'Ver-Asignacion-Informe',
            'Ver-Aspecto',
            'Ver-Comite',
            'Ver-Convocatoria',
            'Ver-Documento',
            'Ver-Evaluacion',
            'Ver-Horas_Propuestas',
            'Ver-Informe',
            'Ver-Linea',
            'Ver-Seguimiento-Informe',
            'Ver-Productose',
            'Ver-Protocolo',
            'Ver-Protprod',
            'Ver-ProyectoConvenio',
            'Ver-Periodo-Envio-Inf',
            'Ver-Preguntas-Informe',
            'Ver-Resultado',
            'Ver-Resultado-EvaInforme',
            'Ver-Valor',
            'Ver-Catalogo-Investigaciones',

            //Crear Planeaciones:
            'Crear-Días-No-laborables',
            'Crear-Estrategias',
            'Crear-Ejes',
            'Crear-Fechas',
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
            'Crear-Vista_Administrador',

            //Crear Investigacion:
            'Crear-Actividad',
            'Crear-Asignacion',
            'Crear-Asignacion-Informe',
            'Crear-Aspecto',
            'Crear-Comite',
            'Crear-Convocatoria',
            'Crear-Documento',
            'Crear-Evaluacion',
            'Crear-Horas_Propuestas',
            'Crear-Informe',
            'Crear-Linea',
            'Crear-Seguimiento-Informe',
            'Crear-Productose',
            'Crear-Protocolo',
            'Crear-Protprod',
            'Crear-ProyectoConvenio',
            'Crear-Periodo-Envio-Inf',
            'Crear-Preguntas-Informe',
            'Crear-Resultado',
            'Crear-Resultado-EvaInforme',
            'Crear-Valor',


            //Editar planeaciones:
            'Editar-Días-No-laborables',
            'Editar-Estrategias',
            'Editar-Ejes',
            'Editar-Fechas',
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
            'Editar-Vista_Administrador',

            //Editar investigacion:
            'Editar-Actividad',
            'Editar-Asignacion',
            'Editar-Asignacion-Informe',
            'Editar-Aspecto',
            'Editar-Comite',
            'Editar-Convocatoria',
            'Editar-Documento',
            'Editar-Evaluacion',
            'Editar-Horas_Propuestas',
            'Editar-Informe',
            'Editar-Linea',
            'Editar-Seguimiento-Informe',
            'Editar-Productose',
            'Editar-Protocolo',
            'Editar-Protprod',
            'Editar-ProyectoConvenio',
            'Editar-Periodo-Envio-Inf',
            'Editar-Preguntas-Informe',
            'Editar-Resultado',
            'Editar-Resultado-EvaInforme',
            'Editar-Valor',

            //Eliminar planeaciones:
            'Borrar-Días-No-laborables',
            'Borrar-Estrategias',
            'Borrar-Ejes',
            'Borrar-Fechas',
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
            'Borrar-Vista_Administrador',

            //Eliminar investigaciones:
            'Borrar-Actividad',
            'Borrar-Asignacion',
            'Borrar-Asignacion-Informe',
            'Borrar-Aspecto',
            'Borrar-Comite',
            'Borrar-Convocatoria',
            'Borrar-Documento',
            'Borrar-Evaluacion',
            'Borrar-Horas_Propuestas',
            'Borrar-Informe',
            'Borrar-Linea',
            'Borrar-Seguimiento-Informe',
            'Borrar-Productose',
            'Borrar-Protocolo',
            'Borrar-Protprod',
            'Borrar-ProyectoConvenio',
            'Borrar-Periodo-Envio-Inf',
            'Borrar-Preguntas-Informe',
            'Borrar-Resultado',
            'Borrar-Resultado-EvaInforme',
            'Borrar-Valor',
        ];

        foreach($permisos as $permiso){
            Permission::create(['name'=>$permiso]);
}
    }
}
