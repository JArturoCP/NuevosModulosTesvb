<?php

namespace App\Http\Controllers\Planeaciones;

use App\Http\Controllers\Controller;
use App\Models\CalPeriodosCalifica;
use App\Models\Planeaciones\PlanControlAdmin;
use App\Models\Planeaciones\Planeacion;
use App\Models\Planeaciones\PlanUnidade;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        // Formatear las fechas
        $fecha_eva = Carbon::createFromFormat('d-m-Y', $request->fecha_eva)->format('Y-m-d');
        $fecha_rev = Carbon::createFromFormat('d-m-Y', $request->fecha_rev)->format('Y-m-d');
        $fecha_entrega = Carbon::createFromFormat('d-m-Y', $request->fecha_entrega)->format('Y-m-d');

        // Crear el registro en plan_control_admin
        $plan_control_admin = PlanControlAdmin::create([
            'id_unidad' => $request->id_unidad,
            'grupo' => $request->grupo,  // Guardar el grupo
            'fecha_evaluacion' => $fecha_eva,
            'fecha_revision' => $fecha_rev,
            'fecha_entrega' => $fecha_entrega,
        ]);

        $unidadId = $request->id_unidad;
        $grupo = $request->grupo;  // Guardar el grupo

        // Obtener los resultados
        $resultados = PlanUnidade::join('plan_temarios as t', 'plan_unidades.id_temario', '=', 't.id_temario')
            ->join('gnral_materias as m', 't.id_materia', '=', 'm.id_materia')
            ->join('plan_encabezado as e', 't.id_temario', '=', 'e.id_temario')
            ->join('cal_unidades as cu', 'plan_unidades.numero', '=', 'cu.id_unidad')
            ->where('plan_unidades.id_unidad', $request->id_unidad)
            ->select('plan_unidades.nombre', 'm.id_materia', 't.id_materia', 'e.id_periodo', 'e.grupo', 'cu.id_unidad as cal_unidad_id')
            ->groupBy('plan_unidades.nombre', 'm.id_materia', 't.id_materia', 'e.id_periodo', 'e.grupo', 'cu.id_unidad')
            ->get();

        // Iterar sobre los resultados
        foreach ($resultados as $resultado) {
            $ultimoDigitoGrupo = substr($resultado->grupo, -1);

            // Buscar si ya existe un registro en CalPeriodosCalifica
            $calPeriodosCalifica = CalPeriodosCalifica::where('id_unidad', $resultado->cal_unidad_id)
                ->where('id_periodos', $resultado->id_periodo)
                ->where('id_materia', $resultado->id_materia)
                ->where('id_grupo', $ultimoDigitoGrupo)
                ->first();

            // Si existe, actualizar el registro
            if ($calPeriodosCalifica) {
                $calPeriodosCalifica->update([
                    'fecha' => $fecha_entrega,
                    'id_grupo' => $grupo,  // Actualizar el grupo
                ]);
            } else {
                // Si no existe, crear un nuevo registro
                CalPeriodosCalifica::create([
                    'fecha' => $fecha_entrega,
                    'id_unidad' => $resultado->cal_unidad_id,
                    'id_periodos' => $resultado->id_periodo,
                    'id_materia' => $resultado->id_materia,
                    'id_grupo' => $ultimoDigitoGrupo,
                    'evaluada' => 0,
                    'acciones_preventivas' => null,
                ]);
            }
        }

        // Redirigir al usuario después de guardar los datos
        return redirect()->back();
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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $controlAdmin = PlanControlAdmin::find($id);

        $unidad = PlanUnidade::findOrFail($controlAdmin->id_unidad);
        //falta id_materia
        $materias = PlanControlAdmin::join("plan_unidades","plan_control_admins.id_unidad","plan_unidades.id_unidad")
            ->join("plan_temarios","plan_unidades.id_temario","plan_temarios.id_temario")
            ->join("gnral_materias","gnral_materias.id_materia","plan_temarios.id_materia")
            ->join("gnral_reticulas","gnral_reticulas.id_reticula","gnral_materias.id_reticula")
            ->where("plan_control_admins.id_control_admin",$controlAdmin->id_control_admin)
            ->select("plan_temarios.id_materia","gnral_reticulas.id_carrera")
            ->first();

        $fechas_no_laborales = Planeacion::fechas_no_laborales(session('id_docente'), session('id_periodo'), session('id_periodo_carrera'),$controlAdmin->grupo,$materias->id_materia);

        $fechas_sesion = Planeacion::fechas_sesion($unidad->id_temario, session('id_periodo'),$materias->id_carrera, $controlAdmin->grupo);

        $fecha_evaluacion_no_disp = Planeacion::fechas_eva($unidad->id_temario, $controlAdmin->grupo);
        foreach ($fecha_evaluacion_no_disp as $key => $fecha ) {
            foreach ($fecha as $key => $f) {
                $fecha_eval = Carbon::createFromFormat('Y-m-d', $f->fecha_evaluacion)->format('d-m-Y');
                $fecha_rev = Carbon::createFromFormat('Y-m-d', $f->fecha_revision)->format('d-m-Y');
                $fechaa_ent = Carbon::createFromFormat('Y-m-d', $f->fecha_entrega)->format('d-m-Y');

                $f['fecha_evaluacion'] = $fecha_eval;
                $f['fecha_revision'] = $fecha_rev;
                $f['fecha_entrega'] = $fechaa_ent;
            }
        }
        foreach ($fechas_sesion as $key => $fecha ) {
            foreach ($fecha as $key => $f) {
                $fechaa = Carbon::createFromFormat('Y-m-d', $f->fecha_sesion)->format('d-m-Y');
                $f['fecha_sesion'] = $fechaa;
            }
        }
        $controlAdmin['fecha_evaluacion'] = Carbon::createFromFormat('Y-m-d', $controlAdmin->fecha_evaluacion)->format('d-m-Y');
        $controlAdmin['fecha_revision'] = Carbon::createFromFormat('Y-m-d', $controlAdmin->fecha_revision)->format('d-m-Y');
        $controlAdmin['fecha_entrega'] = Carbon::createFromFormat('Y-m-d', $controlAdmin->fecha_entrega)->format('d-m-Y');

        $unidad_actual = $unidad->id_unidad;
        $fechas_unidad_anterior = [];

        //if ($unidad_actual && $unidad_actual > 1) {
            $unidad_anterior = PlanUnidade::join('plan_control_admins', 'plan_unidades.id_unidad', '=', 'plan_control_admins.id_unidad')
                ->where('plan_unidades.id_unidad', $unidad_actual + 1)
                ->select(
                    'plan_unidades.nombre',
                    'plan_unidades.id_unidad',
                    'plan_control_admins.id_unidad as admin_id_unidad',
                    'plan_control_admins.fecha_evaluacion',
                    'plan_control_admins.fecha_revision',
                    'plan_control_admins.fecha_entrega'
                )
                ->first();

            if ($unidad_anterior) {
                $fechas_unidad_anterior = [
                    'fecha_evaluacion' => $unidad_anterior->fecha_evaluacion ? \Carbon\Carbon::parse($unidad_anterior->fecha_evaluacion)->format('d-m-Y') : null,
                    'fecha_revision' => $unidad_anterior->fecha_revision ? \Carbon\Carbon::parse($unidad_anterior->fecha_revision)->format('d-m-Y') : null,
                    'fecha_entrega' => $unidad_anterior->fecha_entrega ? \Carbon\Carbon::parse($unidad_anterior->fecha_entrega)->format('d-m-Y') : null,
                ];

            }
        //}


        return redirect()->back()->with([
            'edit_fecha_eva'=>true,
            'id_unidad'=> $controlAdmin->id_unidad,
            'unidad_anterior' => $fechas_unidad_anterior,
            'grupo'=>$controlAdmin->grupo,
            'fechas_disp'=>$fechas_no_laborales,
            'fechas_no_disp'=>$fechas_sesion,
            'unidad'=> $unidad,
            "fecha_evaluacion_no_disp"=> $fecha_evaluacion_no_disp,
            'controlAdmin'=>$controlAdmin]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PlanControlAdmin $ControlAdmin)
    {
        $fecha_eva = Carbon::createFromFormat('d-m-Y', $request->fecha_eva)->format('Y-m-d');
        $fecha_rev = Carbon::createFromFormat('d-m-Y', $request->fecha_rev)->format('Y-m-d');
        $fecha_entrega = Carbon::createFromFormat('d-m-Y', $request->fecha_entrega)->format('Y-m-d');

        $ControlAdmin->update([
            'fecha_evaluacion' => $fecha_eva,
            'fecha_revision' => $fecha_rev,
            'fecha_entrega' => $fecha_entrega,
        ]);
        $resultados = PlanUnidade::join('plan_temarios as t', 'plan_unidades.id_temario', '=', 't.id_temario')
            ->join('gnral_materias as m', 't.id_materia', '=', 'm.id_materia')
            ->join('plan_encabezado as e', 't.id_temario', '=', 'e.id_temario')
            ->join('cal_unidades as cu', 'plan_unidades.numero', '=', 'cu.id_unidad')
            ->where('plan_unidades.id_unidad', $ControlAdmin->id_unidad)
            ->select('plan_unidades.nombre', 'm.id_materia', 't.id_materia', 'e.id_periodo', 'e.grupo', 'cu.id_unidad as cal_unidad_id')
            ->groupBy('plan_unidades.nombre', 'm.id_materia', 't.id_materia', 'e.id_periodo', 'e.grupo', 'cu.id_unidad')
            ->get();

        foreach ($resultados as $resultado) {
            $ultimoDigitoGrupo = substr($resultado->grupo, -1);
            $calPeriodosCalifica = CalPeriodosCalifica::where('id_unidad', $resultado->cal_unidad_id)
                ->where('id_periodos', $resultado->id_periodo)
                ->where('id_materia', $resultado->id_materia)
                ->where('id_grupo', $ultimoDigitoGrupo)
                ->first();

            if ($calPeriodosCalifica) {
                $calPeriodosCalifica->update([
                    'fecha' => $fecha_entrega,
                ]);
            } else {
                CalPeriodosCalifica::create([
                    'fecha' => $fecha_entrega,
                    'id_unidad' => $resultado->cal_unidad_id,
                    'id_periodos' => $resultado->id_periodo,
                    'id_materia' => $resultado->id_materia,
                    'id_grupo' => $ultimoDigitoGrupo,
                    'evaluada' => 0,
                    'acciones_preventivas' => null,
                ]);
            }
        }

        return redirect()->back();
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {

        $controlAdmin = PlanControlAdmin::find($id)->delete();
        return redirect()->back();
    }
}
