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
            'Planeacion Ver Dias No Laborables', 'Planeacion Ver Estrategias', 'Planeacion Ver Ejes Evaluacion', 'Planeacion Ver Fechas',
            'Planeacion Ver Plan Control Administrativo', 'Planeacion Ver Plan Encabezado', 'Planeacion Ver Plan Estrategia',
            'Planeacion Ver Plan Producto', 'Planeacion Ver Plan Secuencia Didactica', 'Planeacion Ver Plan Subtema',
            'Planeacion Ver Plan Temario', 'Planeacion Ver Plan Unidad', 'Planeacion Ver Proyecto Practica', 'Planeacion Ver Reticula',
            'Planeacion Ver Rol', 'Planeacion Ver Usuario', 'Planeacion Ver Planeacion', 'Planeacion Ver Vista Administrador',
            'Planeacion Ver Catalogo Planeaciones','Planeacion Ver Cambio Periodo'
        ];

        $planeacionesCrear = [
            'Planeacion Crear Dias No Laborables', 'Planeacion Crear Estrategias', 'Planeacion Crear Ejes', 'Planeacion Crear Fechas',
            'Planeacion Crear Plan Control Administrativo', 'Planeacion Crear Plan Encabezado', 'Planeacion Crear Plan Estrategia',
            'Planeacion Crear Plan Producto', 'Planeacion Crear Plan Secuencia Didactica', 'Planeacion Crear Plan Subtema',
            'Planeacion Crear Plan Temario', 'Planeacion Crear Plan Unidad', 'Planeacion Crear Proyecto Practica', 'Planeacion Crear Reticula',
            'Planeacion Crear Rol', 'Planeacion Crear Usuario', 'Planeacion Crear Planeacion', 'Planeacion Crear Vista Administrador'
        ];

        $planeacionesEditar = [
            'Planeacion Editar Dias No Laborables', 'Planeacion Editar Estrategias', 'Planeacion Editar Ejes', 'Planeacion Editar Fechas',
            'Planeacion Editar Plan Control Administrativo', 'Planeacion Editar Plan Encabezado', 'Planeacion Editar Plan Estrategia',
            'Planeacion Editar Plan Producto', 'Planeacion Editar Plan Secuencia Didactica', 'Planeacion Editar Plan Subtema',
            'Planeacion Editar Plan Temario', 'Planeacion Editar Plan Unidad', 'Planeacion Editar Proyecto Practica', 'Planeacion Editar Reticula',
            'Planeacion Editar Rol', 'Planeacion Editar Usuario', 'Planeacion Editar Planeacion', 'Planeacion Editar Vista Administrador'
        ];

        $planeacionesBorrar = [
            'Planeacion Borrar Dias No Laborables', 'Planeacion Borrar Estrategias', 'Planeacion Borrar Ejes', 'Planeacion Borrar Fechas',
            'Planeacion Borrar Plan Control Administrativo', 'Planeacion Borrar Plan Encabezado', 'Planeacion Borrar Plan Estrategia',
            'Planeacion Borrar Plan Producto', 'Planeacion Borrar Plan Secuencia Didactica', 'Planeacion Borrar Plan Subtema',
            'Planeacion Borrar Plan Temario', 'Planeacion Borrar Plan Unidad', 'Planeacion Borrar Proyecto Practica', 'Planeacion Borrar Reticula',
            'Planeacion Borrar Rol', 'Planeacion Borrar Usuario', 'Planeacion Borrar Planeacion', 'Planeacion Borrar Vista Administrador'
        ];


        // Investigaciones - Ver, Crear, Editar, Borrar
        $investigacionesVer = [
            'Investigacion Ver Actividad', 'Investigacion Ver Asignacion', 'Investigacion Ver Asignacion Informe', 'Investigacion Ver Aspecto',
            'Investigacion Ver Comite', 'Investigacion Ver Convocatoria', 'Investigacion Ver Documento', 'Investigacion Ver Evaluacion',
            'Investigacion Ver Horas Propuestas', 'Investigacion Ver Informe', 'Investigacion Ver Linea', 'Investigacion Ver Seguimiento Informe',
            'Investigacion Ver Productose', 'Investigacion Ver Protocolo', 'Investigacion Ver Protprod', 'Investigacion Ver Proyecto Convenio',
            'Investigacion Ver Periodo Envio Informe', 'Investigacion Ver Preguntas Informe', 'Investigacion Ver Resultado', 'Investigacion Ver Resultado Evaluacion Informe',
            'Investigacion Ver Valor', 'Investigacion Ver Catalogo Investigaciones'
        ];


        $investigacionesCrear = [
            'Investigacion Crear Actividad', 'Investigacion Crear Asignacion', 'Investigacion Crear Asignacion Informe', 'Investigacion Crear Aspecto',
            'Investigacion Crear Comite', 'Investigacion Crear Convocatoria', 'Investigacion Crear Documento', 'Investigacion Crear Evaluacion',
            'Investigacion Crear Horas Propuestas', 'Investigacion Crear Informe', 'Investigacion Crear Linea', 'Investigacion Crear Seguimiento Informe',
            'Investigacion Crear Productose', 'Investigacion Crear Protocolo', 'Investigacion Crear Protprod', 'Investigacion Crear Proyecto Convenio',
            'Investigacion Crear Periodo Envio Informe', 'Investigacion Crear Preguntas Informe', 'Investigacion Crear Resultado', 'Investigacion Crear Resultado Evaluacion Informe',
            'Investigacion Crear Valor'
        ];


        $investigacionesEditar = [
            'Investigacion Editar Actividad', 'Investigacion Editar Asignacion', 'Investigacion Editar Asignacion Informe', 'Investigacion Editar Aspecto',
            'Investigacion Editar Comite', 'Investigacion Editar Convocatoria', 'Investigacion Editar Documento', 'Investigacion Editar Evaluacion',
            'Investigacion Editar Horas Propuestas', 'Investigacion Editar Informe', 'Investigacion Editar Linea', 'Investigacion Editar Seguimiento Informe',
            'Investigacion Editar Productose', 'Investigacion Editar Protocolo', 'Investigacion Editar Protprod', 'Investigacion Editar Proyecto Convenio',
            'Investigacion Editar Periodo Envio Informe', 'Investigacion Editar Preguntas Informe', 'Investigacion Editar Resultado', 'Investigacion Editar Resultado Evaluacion Informe',
            'Investigacion Editar Valor'
        ];


        $investigacionesBorrar = [
            'Investigacion Borrar Actividad', 'Investigacion Borrar Asignacion', 'Investigacion Borrar Asignacion Informe', 'Investigacion Borrar Aspecto',
            'Investigacion Borrar Comite', 'Investigacion Borrar Convocatoria', 'Investigacion Borrar Documento', 'Investigacion Borrar Evaluacion',
            'Investigacion Borrar Horas Propuestas', 'Investigacion Borrar Informe', 'Investigacion Borrar Linea', 'Investigacion Borrar Seguimiento Informe',
            'Investigacion Borrar Productose', 'Investigacion Borrar Protocolo', 'Investigacion Borrar Protprod', 'Investigacion Borrar Proyecto Convenio',
            'Investigacion Borrar Periodo Envio Informe', 'Investigacion Borrar Preguntas Informe', 'Investigacion Borrar Resultado', 'Investigacion Borrar Resultado Evaluacion Informe',
            'Investigacion Borrar Valor'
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
