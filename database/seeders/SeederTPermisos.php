<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class SeederTPermisos extends Seeder
{
    public function run()
    {
        // Planeaciones - Ver, Crear, Editar, Borrar
        $planeacionesVer = [
            'Planeacion Ver Catalogo Planeaciones','Planeacion Ver Cambio Periodo','Planeacion Ver Plan Producto','Planeacion Ver Ejes',
            'Planeacion Ver Factores','Planeacion Ver Estrategias','Planeacion Ver Reticulas','Planeacion Ver Fechas','Planeacion Ver Planeacion',
            'Planeacion Ver Rol','Planeacion Ver Usuario','Planeacion Ver Control Administrativo'
        ];

        $planeacionesCrear = [
            'Planeacion Crear Plan Producto','Planeacion Crear Ejes','Planeacion Crear Factores','Planeacion Crear Estrategias',
            'Planeacion Crear Reticulas','Planeacion Crear Fechas','Planeacion Crear Planeacion','Planeacion Crear Rol',
            'Planeacion Crear Usuario','Planeacion Crear Control Administrativo'

        ];

        $planeacionesEditar = [
            'Planeacion Editar Plan Producto','Planeacion Editar Ejes','Planeacion Editar Factores','Planeacion Editar Estrategias',
            'Planeacion Editar Reticulas','Planeacion Editar Fechas','Planeacion Editar Planeacion', 'Planeacion Editar Rol',
            'Planeacion Editar Usuario','Planeacion Editar Control Administrativo'

        ];

        $planeacionesBorrar = [
            'Planeacion Borrar Plan Producto','Planeacion Borrar Ejes','Planeacion Borrar Factores','Planeacion Borrar Estrategias',
            'Planeacion Borrar Reticulas','Planeacion Borrar Fechas','Planeacion Borrar Planeacion','Planeacion Borrar Rol',
            'Planeacion Borrar Usuario','Planeacion Borrar Control Administrativo'

        ];


        // Investigaciones - Ver, Crear, Editar, Borrar
        $investigacionesVer = [
            'Investigacion Ver Catalogo Investigaciones','Investigacion Ver Protocolo','Investigacion Ver Asignacion Protocolo','Investigacion Ver Horas Propuestas',
            'Investigacion Ver Evaluacion Protocolo','Investigacion Ver Informe', 'Investigacion Ver Asignacion Informe','Investigacion Ver Seguimiento Informe','Investigacion Ver Resultado Evaluacion Informe',
            'Investigacion Ver Periodo Envio Informe','Investigacion Ver Preguntas Informe','Investigacion Ver Productos Esperados','Investigacion Ver Aspecto',
            'Investigacion Ver Valor','Investigacion Ver Resultado','Investigacion Ver Linea','Investigacion Ver Convocatoria','Investigacion Ver Comite',
            'Investigacion Ver Proyecto Convenio', 'Investigacion Ver Periodo Envio','Investigacion Ver Producto Protocolo','Investigacion Ver Resumen',

        ];


        $investigacionesCrear = [
            'Investigacion Crear Protocolo','Investigacion Crear Asignacion Protocolo','Investigacion Crear Horas Propuestas','Investigacion Crear Evaluacion Protocolo',
            'Investigacion Crear Comite','Investigacion Crear Informe','Investigacion Crear Seguimiento Informe', 'Investigacion Crear Periodo Envio',
            'Investigacion Crear Preguntas Informe','Investigacion Crear Productos Esperados','Investigacion Crear Resultado Evaluacion Informe',
            'Investigacion Crear Producto Protocolo','Investigacion Crear Resumen'

        ];


        $investigacionesEditar = [
            'Investigacion Editar Protocolo','Investigacion Editar Asignacion Protocolo','Investigacion Editar Horas Propuestas','Investigacion Editar Evaluacion Protocolo',
            'Investigacion Editar Comite','Investigacion Editar Informe','Investigacion Editar Seguimiento Informe','Investigacion Editar Periodo Envio',
            'Investigacion Editar Preguntas Informe','Investigacion Editar Productos Esperados','Investigacion Editar Resultado Evaluacion Informe',
            'Investigacion Editar Producto Protocolo','Investigacion Editar Resumen'

        ];


        $investigacionesBorrar = [
            'Investigacion Borrar Protocolo','Investigacion Borrar Asignacion Protocolo','Investigacion Borrar Horas Propuestas','Investigacion Borrar Evaluacion Protocolo',
            'Investigacion Borrar Comite','Investigacion Borrar Informe','Investigacion Borrar Seguimiento Informe', 'Investigacion Borrar Periodo Envio',
            'Investigacion Borrar Preguntas Informe','Investigacion Borrar Productos Esperados','Investigacion Borrar Resultado Evaluacion Informe',
            'Investigacion Borrar Producto Protocolo','Investigacion Borrar

             Resumen'
        ];


        $permisos = array_merge(
            $planeacionesVer, $planeacionesCrear, $planeacionesEditar, $planeacionesBorrar,
            $investigacionesVer, $investigacionesCrear, $investigacionesEditar, $investigacionesBorrar
        );

        foreach ($permisos as $permiso) {
            Permission::create(['name' => $permiso]);
        }

    }
}
