<?php

namespace App\Http\Controllers\Planeaciones;

use App\Http\Controllers\Controller;
use App\Models\CalPeriodosCalifica;
use App\Models\Planeaciones\PlanControlAdmin;
use App\Models\Planeaciones\Planeacion;
use App\Models\Planeaciones\PlanUnidade;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PlanControlAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $resultadoFechas = $this->validarYConvertirFechasControlAdmin($request);

        if (!$resultadoFechas['ok']) {
            return $this->regresarConErroresDeFechas($resultadoFechas['errores'], $request);
        }

        $fecha_eva = $resultadoFechas['fechas']['fecha_eva'];
        $fecha_rev = $resultadoFechas['fechas']['fecha_rev'];
        $fecha_entrega = $resultadoFechas['fechas']['fecha_entrega'];

        $plan_control_admin = PlanControlAdmin::updateOrCreate(
            [
                'id_unidad' => $request->id_unidad,
                'grupo' => $request->grupo,
                'id_encabezado' => $request->id_encabezado,
            ],
            [
                'fecha_evaluacion' => $fecha_eva,
                'fecha_revision' => $fecha_rev,
                'fecha_entrega' => $fecha_entrega,
                'id_encabezado' => $request->id_encabezado,
            ]
        );

        $grupo = $request->grupo;

        $resultados = PlanUnidade::join('plan_temarios as t', 'plan_unidades.id_temario', '=', 't.id_temario')
            ->join('gnral_materias as m', 't.id_materia', '=', 'm.id_materia')
            ->join('plan_encabezado as e', 't.id_temario', '=', 'e.id_temario')
            ->join('cal_unidades as cu', 'plan_unidades.numero', '=', 'cu.id_unidad')
            ->where('plan_unidades.id_unidad', $request->id_unidad)
            ->where('e.grupo', $grupo)
            ->select(
                'plan_unidades.nombre',
                'm.id_materia',
                't.id_materia',
                'e.id_periodo',
                'e.grupo',
                'cu.id_unidad as cal_unidad_id'
            )
            ->groupBy(
                'plan_unidades.nombre',
                'm.id_materia',
                't.id_materia',
                'e.id_periodo',
                'e.grupo',
                'cu.id_unidad'
            )
            ->get();

        foreach ($resultados as $resultado) {
            $ultimoDigitoGrupo = substr($grupo, -1);

            CalPeriodosCalifica::updateOrCreate(
                [
                    'id_unidad' => $resultado->cal_unidad_id,
                    'id_periodos' => $resultado->id_periodo,
                    'id_materia' => $resultado->id_materia,
                    'id_grupo' => $ultimoDigitoGrupo,
                ],
                [
                    'fecha' => $fecha_entrega,
                    'evaluada' => 0,
                    'acciones_preventivas' => null,
                ]
            );
        }

        return redirect()->back()
            ->with('success', 'Fechas de evaluación guardadas correctamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $controlAdmin = PlanControlAdmin::findOrFail($id);

        $unidad = PlanUnidade::findOrFail($controlAdmin->id_unidad);

        $materias = PlanControlAdmin::join("plan_unidades", "plan_control_admins.id_unidad", "plan_unidades.id_unidad")
            ->join("plan_temarios", "plan_unidades.id_temario", "plan_temarios.id_temario")
            ->join("gnral_materias", "gnral_materias.id_materia", "plan_temarios.id_materia")
            ->join("gnral_reticulas", "gnral_reticulas.id_reticula", "gnral_materias.id_reticula")
            ->where("plan_control_admins.id_control_admin", $controlAdmin->id_control_admin)
            ->select("plan_temarios.id_materia", "gnral_reticulas.id_carrera")
            ->first();

        $fechas_no_laborales = Planeacion::fechas_no_laborales(
            session('id_docente'),
            session('id_periodo'),
            session('id_periodo_carrera'),
            $controlAdmin->grupo,
            $materias->id_materia
        );

        $fechas_sesion = Planeacion::fechas_sesion(
            $unidad->id_temario,
            session('id_periodo'),
            $materias->id_carrera,
            $controlAdmin->grupo
        );

        $fecha_evaluacion_no_disp = Planeacion::fechas_eva(
            $unidad->id_temario,
            $controlAdmin->grupo,
            $controlAdmin->id_encabezado
        );

        foreach ($fecha_evaluacion_no_disp as $key => $f) {
            $f['fecha_evaluacion'] = $this->formatearFechaVista($f->fecha_evaluacion);
            $f['fecha_revision'] = $this->formatearFechaVista($f->fecha_revision);
            $f['fecha_entrega'] = $this->formatearFechaVista($f->fecha_entrega);
        }

        foreach ($fechas_sesion as $key => $fecha) {
            foreach ($fecha as $key => $f) {
                $f['fecha_sesion'] = $this->formatearFechaVista($f->fecha_sesion);
            }
        }

        $controlAdmin['fecha_evaluacion'] = $this->formatearFechaVista($controlAdmin->fecha_evaluacion);
        $controlAdmin['fecha_revision'] = $this->formatearFechaVista($controlAdmin->fecha_revision);
        $controlAdmin['fecha_entrega'] = $this->formatearFechaVista($controlAdmin->fecha_entrega);

        /*
         * Fechas de la unidad posterior estrictamente consecutiva.
         * Regla funcional: unidad 1 solo comparte con 2, 2 con 3, 3 con 4, etc.
         * Nunca se permite saltar de 1 a 3, de 1 a 4, etc.
         */
        $fechas_unidad_anterior = $this->obtenerFechasUnidadPosteriorConsecutiva(
            $unidad,
            $controlAdmin->grupo,
            $controlAdmin->id_encabezado
        );

        return redirect()->back()->with([
            'edit_fecha_eva' => true,
            'id_unidad' => $controlAdmin->id_unidad,
            'unidad_anterior' => $fechas_unidad_anterior,
            'grupo' => $controlAdmin->grupo,
            'fechas_disp' => $fechas_no_laborales,
            'fechas_no_disp' => $fechas_sesion,
            'unidad' => $unidad,
            'fecha_evaluacion_no_disp' => $fecha_evaluacion_no_disp,
            'controlAdmin' => $controlAdmin,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Planeaciones\PlanControlAdmin  $ControlAdmin
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PlanControlAdmin $ControlAdmin)
    {
        $resultadoFechas = $this->validarYConvertirFechasControlAdmin($request);

        if (!$resultadoFechas['ok']) {
            return $this->regresarConErroresDeFechas($resultadoFechas['errores'], $request, $ControlAdmin);
        }

        $fecha_eva = $resultadoFechas['fechas']['fecha_eva'];
        $fecha_rev = $resultadoFechas['fechas']['fecha_rev'];
        $fecha_entrega = $resultadoFechas['fechas']['fecha_entrega'];

        $ControlAdmin->update([
            'fecha_evaluacion' => $fecha_eva,
            'fecha_revision' => $fecha_rev,
            'fecha_entrega' => $fecha_entrega,
        ]);

        $grupo = $ControlAdmin->grupo;

        $resultados = PlanUnidade::join('plan_temarios as t', 'plan_unidades.id_temario', '=', 't.id_temario')
            ->join('gnral_materias as m', 't.id_materia', '=', 'm.id_materia')
            ->join('plan_encabezado as e', 't.id_temario', '=', 'e.id_temario')
            ->join('cal_unidades as cu', 'plan_unidades.numero', '=', 'cu.id_unidad')
            ->where('plan_unidades.id_unidad', $ControlAdmin->id_unidad)
            ->where('e.grupo', $grupo)
            ->select(
                'plan_unidades.nombre',
                'm.id_materia',
                't.id_materia',
                'e.id_periodo',
                'e.grupo',
                'cu.id_unidad as cal_unidad_id'
            )
            ->groupBy(
                'plan_unidades.nombre',
                'm.id_materia',
                't.id_materia',
                'e.id_periodo',
                'e.grupo',
                'cu.id_unidad'
            )
            ->get();

        foreach ($resultados as $resultado) {
            $ultimoDigitoGrupo = substr($grupo, -1);

            CalPeriodosCalifica::updateOrCreate(
                [
                    'id_unidad' => $resultado->cal_unidad_id,
                    'id_periodos' => $resultado->id_periodo,
                    'id_materia' => $resultado->id_materia,
                    'id_grupo' => $ultimoDigitoGrupo,
                ],
                [
                    'fecha' => $fecha_entrega,
                    'evaluada' => 0,
                    'acciones_preventivas' => null,
                ]
            );
        }

        return redirect()->back()
            ->with('success', 'Fechas de evaluación actualizadas correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $controlAdmin = PlanControlAdmin::findOrFail($id);
        $controlAdmin->delete();

        return redirect()->back();
    }

    /**
     * Valida y convierte las fechas del formulario de control administrativo.
     *
     * Evita que Carbon genere error cuando el docente intenta usar
     * "Compartir fecha con otra unidad" sin que exista una fecha posterior.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    private function validarYConvertirFechasControlAdmin(Request $request)
    {
        $errores = [];
        $fechas = [];

        $campos = [
            'fecha_eva' => 'fecha de evaluación',
            'fecha_rev' => 'fecha de revisión',
            'fecha_entrega' => 'fecha de entrega',
        ];

        foreach ($campos as $campo => $nombreCampo) {
            $valor = trim((string) $request->input($campo, ''));

            if ($valor === '') {
                $errores[$campo] = $this->mensajeCompartirFechaVacia();
                continue;
            }

            $fechaConvertida = $this->normalizarFechaControlAdmin($valor);

            if (!$fechaConvertida) {
                $errores[$campo] = 'La ' . $nombreCampo . ' no tiene un formato válido. Seleccione una fecha disponible antes de guardar.';
                continue;
            }

            $fechas[$campo] = $fechaConvertida;
        }

        if (!empty($errores)) {
            return [
                'ok' => false,
                'errores' => $errores,
                'fechas' => [],
            ];
        }

        return [
            'ok' => true,
            'errores' => [],
            'fechas' => $fechas,
        ];
    }

    /**
     * Convierte una fecha recibida desde la vista a formato Y-m-d.
     *
     * Soporta:
     * - d-m-Y
     * - Y-m-d
     * - d/m/Y
     * - Y/m/d
     *
     * @param  string|null  $fecha
     * @return string|null
     */
    private function normalizarFechaControlAdmin($fecha)
    {
        if (!$fecha) {
            return null;
        }

        $fecha = trim((string) $fecha);

        if ($fecha === '') {
            return null;
        }

        $formatos = [
            'd-m-Y',
            'Y-m-d',
            'd/m/Y',
            'Y/m/d',
        ];

        foreach ($formatos as $formato) {
            try {
                $carbon = Carbon::createFromFormat('!' . $formato, $fecha);

                if ($carbon && $carbon->format($formato) === $fecha) {
                    return $carbon->format('Y-m-d');
                }
            } catch (\Exception $e) {
                //
            }
        }

        try {
            return Carbon::parse($fecha)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Convierte una fecha de BD a d-m-Y para la vista.
     *
     * @param  string|null  $fecha
     * @return string|null
     */
    private function formatearFechaVista($fecha)
    {
        if (!$fecha) {
            return null;
        }

        try {
            return Carbon::parse($fecha)->format('d-m-Y');
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Regresa con errores sin romper el flujo.
     *
     * @param  array  $errores
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed|null  $controlAdmin
     * @return \Illuminate\Http\RedirectResponse
     */
    private function regresarConErroresDeFechas(array $errores, Request $request, $controlAdmin = null)
    {
        $mensaje = $this->mensajeCompartirFechaVacia();

        $idUnidad = $controlAdmin ? $controlAdmin->id_unidad : $request->id_unidad;
        $grupo = $controlAdmin ? $controlAdmin->grupo : $request->grupo;
        $idEncabezado = $controlAdmin ? $controlAdmin->id_encabezado : $request->id_encabezado;

        $unidad = session('unidad');

        if (!$unidad && $idUnidad) {
            $unidad = PlanUnidade::find($idUnidad);
        }

        $fechasUnidadPosterior = [];

        if ($unidad) {
            $fechasUnidadPosterior = $this->obtenerFechasUnidadPosteriorConsecutiva($unidad, $grupo, $idEncabezado);
        }

        $datosSesion = [
            'error_control_admin' => true,
            'mensaje_control_admin' => $mensaje,
            'id_unidad' => $idUnidad,
            'grupo' => $grupo,
            'unidad' => $unidad,
            'unidad_anterior' => $fechasUnidadPosterior,
            'fechas_disp' => session('fechas_disp', []),
            'fechas_no_disp' => session('fechas_no_disp', []),
            'fecha_evaluacion_no_disp' => session('fecha_evaluacion_no_disp', []),
        ];

        if ($controlAdmin) {
            $datosSesion['edit_fecha_eva'] = true;
            $datosSesion['controlAdmin'] = $controlAdmin;
        } else {
            $datosSesion['fecha_eva'] = true;
        }

        return redirect()->back()
            ->withErrors($errores, 'control_admin')
            ->withInput()
            ->with($datosSesion);
    }

    /**
     * Obtiene fechas de evaluación de la unidad inmediatamente posterior.
     *
     * Regla obligatoria:
     * - Unidad 1 comparte solo con unidad 2.
     * - Unidad 2 comparte solo con unidad 3.
     * - Unidad 3 comparte solo con unidad 4.
     * - No se permite saltar unidades.
     *
     * Se usa el número de unidad, no el id_unidad, porque id_unidad puede no ser consecutivo.
     *
     * @param  \App\Models\Planeaciones\PlanUnidade  $unidad
     * @param  string|int  $grupo
     * @param  int  $idEncabezado
     * @return array
     */
    private function obtenerFechasUnidadPosteriorConsecutiva($unidad, $grupo, $idEncabezado)
    {
        if (!$unidad || !$idEncabezado || $unidad->numero === null) {
            return [];
        }

        $numeroUnidadPosterior = ((int) $unidad->numero) + 1;

        $unidadPosterior = PlanUnidade::join('plan_control_admins', 'plan_unidades.id_unidad', '=', 'plan_control_admins.id_unidad')
            ->where('plan_unidades.id_temario', $unidad->id_temario)
            ->where('plan_unidades.numero', $numeroUnidadPosterior)
            ->where('plan_control_admins.id_encabezado', $idEncabezado)
            ->where('plan_control_admins.grupo', $grupo)
            ->select(
                'plan_unidades.nombre',
                'plan_unidades.numero',
                'plan_unidades.id_unidad',
                'plan_control_admins.id_unidad as admin_id_unidad',
                'plan_control_admins.fecha_evaluacion',
                'plan_control_admins.fecha_revision',
                'plan_control_admins.fecha_entrega'
            )
            ->first();

        if (!$unidadPosterior) {
            return [];
        }

        if (!$unidadPosterior->fecha_evaluacion || !$unidadPosterior->fecha_revision || !$unidadPosterior->fecha_entrega) {
            return [];
        }

        return [
            'numero_unidad' => $unidadPosterior->numero,
            'fecha_evaluacion' => $this->formatearFechaVista($unidadPosterior->fecha_evaluacion),
            'fecha_revision' => $this->formatearFechaVista($unidadPosterior->fecha_revision),
            'fecha_entrega' => $this->formatearFechaVista($unidadPosterior->fecha_entrega),
        ];
    }

    /**
     * Mensaje claro para el caso de compartir fecha sin fecha posterior registrada.
     *
     * @return string
     */
    private function mensajeCompartirFechaVacia()
    {
        return 'No hay una fecha disponible para compartir con otra unidad. Para usar esta opción, primero registre la evaluación en la unidad posterior; después regrese a esta unidad y utilice el botón "Compartir fecha con otra unidad".';
    }
}
