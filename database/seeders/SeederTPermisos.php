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
            'Ver-Planeacion-Dias-No-laborables', 'Ver-Planeacion-Estrategias', 'Ver-Planeacion-Ejes-Evaluacion', 'Ver-Planeacion-Fechas',
            'Ver-Planeacion-Plan_Control_Administrativo', 'Ver-Planeacion-Plan_Encabezado', 'Ver-Planeacion-Plan_Estrategia',
            'Ver-Planeacion-Plan_Producto', 'Ver-Planeacion-Plan_Secuencia_Didáctica', 'Ver-Planeacion-Plan_Subtema',
            'Ver-Planeacion-Plan_Temario', 'Ver-Planeacion-Plan_Unidad', 'Ver-Planeacion-Proyecto_Práctica', 'Ver-Planeacion-Retícula',
            'Ver-Planeacion-Rol', 'Ver-Planeacion-Usuario', 'Ver-Planeacion-Planeacion', 'Ver-Planeacion-Vista_Administrador',
            'Ver-Planeacion-Catalogo_Planeaciones'
        ];

        $planeacionesCrear = [
            'Crear-Planeacion-Dias-No-laborables', 'Crear-Planeacion-Estrategias', 'Crear-Planeacion-Ejes', 'Crear-Planeacion-Fechas',
            'Crear-Planeacion-Plan_Control_Administrativo', 'Crear-Planeacion-Plan_Encabezado', 'Crear-Planeacion-Plan_Estrategia',
            'Crear-Planeacion-Plan_Producto', 'Crear-Planeacion-Plan_Secuencia_Didáctica', 'Crear-Planeacion-Plan_Subtema',
            'Crear-Planeacion-Plan_Temario', 'Crear-Planeacion-Plan_Unidad', 'Crear-Planeacion-Proyecto_Práctica', 'Crear-Planeacion-Retícula',
            'Crear-Planeacion-Rol', 'Crear-Planeacion-Usuario', 'Crear-Planeacion-Planeacion', 'Crear-Planeacion-Vista_Administrador'
        ];

        $planeacionesEditar = [
            'Editar-Planeacion-Dias-No-laborables', 'Editar-Planeacion-Estrategias', 'Editar-Planeacion-Ejes', 'Editar-Planeacion-Fechas',
            'Editar-Planeacion-Plan_Control_Administrativo', 'Editar-Planeacion-Plan_Encabezado', 'Editar-Planeacion-Plan_Estrategia',
            'Editar-Planeacion-Plan_Producto', 'Editar-Planeacion-Plan_Secuencia_Didáctica', 'Editar-Planeacion-Plan_Subtema',
            'Editar-Planeacion-Plan_Temario', 'Editar-Planeacion-Plan_Unidad', 'Editar-Planeacion-Proyecto_Práctica', 'Editar-Planeacion-Retícula',
            'Editar-Planeacion-Rol', 'Editar-Planeacion-Usuario', 'Editar-Planeacion-Planeacion', 'Editar-Planeacion-Vista_Administrador'
        ];

        $planeacionesBorrar = [
            'Borrar-Planeacion-Dias-No-laborables', 'Borrar-Planeacion-Estrategias', 'Borrar-Planeacion-Ejes', 'Borrar-Planeacion-Fechas',
            'Borrar-Planeacion-Plan_Control_Administrativo', 'Borrar-Planeacion-Plan_Encabezado', 'Borrar-Planeacion-Plan_Estrategia',
            'Borrar-Planeacion-Plan_Producto', 'Borrar-Planeacion-Plan_Secuencia_Didáctica', 'Borrar-Planeacion-Plan_Subtema',
            'Borrar-Planeacion-Plan_Temario', 'Borrar-Planeacion-Plan_Unidad', 'Borrar-Planeacion-Proyecto_Práctica', 'Borrar-Planeacion-Retícula',
            'Borrar-Planeacion-Rol', 'Borrar-Planeacion-Usuario', 'Borrar-Planeacion-Planeacion', 'Borrar-Planeacion-Vista_Administrador'
        ];

        // Investigaciones - Ver, Crear, Editar, Borrar
        $investigacionesVer = [
            'Ver-Investigacion-Actividad', 'Ver-Investigacion-Asignacion', 'Ver-Investigacion-Asignacion-Informe', 'Ver-Investigacion-Aspecto',
            'Ver-Investigacion-Comite', 'Ver-Investigacion-Convocatoria', 'Ver-Investigacion-Documento', 'Ver-Investigacion-Evaluacion',
            'Ver-Investigacion-Horas_Propuestas', 'Ver-Investigacion-Informe', 'Ver-Investigacion-Linea', 'Ver-Investigacion-Seguimiento-Informe',
            'Ver-Investigacion-Productose', 'Ver-Investigacion-Protocolo', 'Ver-Investigacion-Protprod', 'Ver-Investigacion-ProyectoConvenio',
            'Ver-Investigacion-Periodo-Envio-Informe', 'Ver-Investigacion-Preguntas-Informe', 'Ver-Investigacion-Resultado', 'Ver-Investigacion-Resultado-Evaluacion-Informe',
            'Ver-Investigacion-Valor', 'Ver-Investigacion-Catalogo-Investigaciones'
        ];

        $investigacionesCrear = [
            'Crear-Investigacion-Actividad', 'Crear-Investigacion-Asignacion', 'Crear-Investigacion-Asignacion-Informe', 'Crear-Investigacion-Aspecto',
            'Crear-Investigacion-Comite', 'Crear-Investigacion-Convocatoria', 'Crear-Investigacion-Documento', 'Crear-Investigacion-Evaluacion',
            'Crear-Investigacion-Horas_Propuestas', 'Crear-Investigacion-Informe', 'Crear-Investigacion-Linea', 'Crear-Investigacion-Seguimiento-Informe',
            'Crear-Investigacion-Productose', 'Crear-Investigacion-Protocolo', 'Crear-Investigacion-Protprod', 'Crear-Investigacion-ProyectoConvenio',
            'Crear-Investigacion-Periodo-Envio-Informe', 'Crear-Investigacion-Preguntas-Informe', 'Crear-Investigacion-Resultado', 'Crear-Investigacion-Resultado-Evaluacion-Informe',
            'Crear-Investigacion-Valor'
        ];

        $investigacionesEditar = [
            'Editar-Investigacion-Actividad', 'Editar-Investigacion-Asignacion', 'Editar-Investigacion-Asignacion-Informe', 'Editar-Investigacion-Aspecto',
            'Editar-Investigacion-Comite', 'Editar-Investigacion-Convocatoria', 'Editar-Investigacion-Documento', 'Editar-Investigacion-Evaluacion',
            'Editar-Investigacion-Horas_Propuestas', 'Editar-Investigacion-Informe', 'Editar-Investigacion-Linea', 'Editar-Investigacion-Seguimiento-Informe',
            'Editar-Investigacion-Productose', 'Editar-Investigacion-Protocolo', 'Editar-Investigacion-Protprod', 'Editar-Investigacion-ProyectoConvenio',
            'Editar-Investigacion-Periodo-Envio-Informe', 'Editar-Investigacion-Preguntas-Informe', 'Editar-Investigacion-Resultado', 'Editar-Investigacion-Resultado-Evaluacion-Informe',
            'Editar-Investigacion-Valor'
        ];

        $investigacionesBorrar = [
            'Borrar-Investigacion-Actividad', 'Borrar-Investigacion-Asignacion', 'Borrar-Investigacion-Asignacion-Informe', 'Borrar-Investigacion-Aspecto',
            'Borrar-Investigacion-Comite', 'Borrar-Investigacion-Convocatoria', 'Borrar-Investigacion-Documento', 'Borrar-Investigacion-Evaluacion',
            'Borrar-Investigacion-Horas_Propuestas', 'Borrar-Investigacion-Informe', 'Borrar-Investigacion-Linea', 'Borrar-Investigacion-Seguimiento-Informe',
            'Borrar-Investigacion-Productose', 'Borrar-Investigacion-Protocolo', 'Borrar-Investigacion-Protprod', 'Borrar-Investigacion-ProyectoConvenio',
            'Borrar-Investigacion-Periodo-Envio-Informe', 'Borrar-Investigacion-Preguntas-Informe', 'Borrar-Investigacion-Resultado', 'Borrar-Investigacion-Resultado-Evaluacion-Informe',
            'Borrar-Investigacion-Valor'
        ];

        // Combine all permissions
        $permisos = array_merge(
            $planeacionesVer, $planeacionesCrear, $planeacionesEditar, $planeacionesBorrar,
            $investigacionesVer, $investigacionesCrear, $investigacionesEditar, $investigacionesBorrar
        );

        foreach ($permisos as $permiso) {
            Permission::create(['name' => $permiso]);
        }
    }
}
