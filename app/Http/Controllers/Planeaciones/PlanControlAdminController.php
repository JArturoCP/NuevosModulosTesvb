<?php

namespace App\Http\Controllers\Planeaciones;

use App\Http\Controllers\Controller;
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
    function __construct()
    {
        $this->middleware('permission:Planeacion Ver Control Administrativo|Planeacion Crear Control Administrativo|Planeacion Editar Control Administrativo|Planeacion Borrar Control Administrativo',['only' => ['index']]);
        $this->middleware('permission:Planeacion Crear Control Administrativo', ['only' => ['create','store']]);
        $this->middleware('permission:Planeacion Editar Control Administrativo', ['only' => ['edit','update']]);
        $this->middleware('permission:Planeacion Borrar Control Administrativo', ['only' => ['destroy']]);
    }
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
        $fecha_eva = Carbon::createFromFormat('d-m-Y', $request->fecha_eva)->format('Y-m-d');
        $fecha_rev = Carbon::createFromFormat('d-m-Y', $request->fecha_rev)->format('Y-m-d');
        $fecha_entrega = Carbon::createFromFormat('d-m-Y', $request->fecha_entrega)->format('Y-m-d');

        $plan_control_admin = PlanControlAdmin::create([
            'id_unidad' => $request->id_unidad,
            'grupo' => $request->grupo,
            'fecha_evaluacion' => $fecha_eva,
            'fecha_revision' => $fecha_rev,
            'fecha_entrega' =>$fecha_entrega,
        ]);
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
        //dd($fechas_sesion);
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
        //return $controlAdmin;
        return redirect()->back()->with(['edit_fecha_eva'=>true, 'id_unidad'=> $controlAdmin->id_unidad, 'grupo'=>$controlAdmin->grupo, 'fechas_disp'=>$fechas_no_laborales, 'fechas_no_disp'=>$fechas_sesion, 'unidad'=> $unidad, "fecha_evaluacion_no_disp"=> $fecha_evaluacion_no_disp,
            'controlAdmin'=>$controlAdmin]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PlanControlAdmin $ControlAdmin)//data building
    {
        //dd($ControlAdmin);
        $request['fecha_evaluacion'] = Carbon::createFromFormat('d-m-Y', $request->fecha_eva)->format('Y-m-d');
        $request['fecha_revision'] = Carbon::createFromFormat('d-m-Y', $request->fecha_rev)->format('Y-m-d');
        $request['fecha_entrega'] = Carbon::createFromFormat('d-m-Y', $request->fecha_entrega)->format('Y-m-d');
        //dd($request->all());
        $ControlAdmin->update($request->all());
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
