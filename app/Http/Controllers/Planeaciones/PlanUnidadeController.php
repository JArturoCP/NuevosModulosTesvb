<?php

namespace App\Http\Controllers\Planeaciones;

use App\Http\Controllers\Controller;
use App\Models\Planeaciones\PlanTemario;
use App\Models\Planeaciones\PlanUnidade;
use Illuminate\Http\Request;

class PlanUnidadeController extends Controller
{
    /*function __construct()
    {
        $this->middleware('permission:Ver-Plan_Unidad|Crear-Plan_Unidad|Editar-Plan_Unidad|Borrar-Plan_Unidad',['only' => ['index']]);
        $this->middleware('permission:Crear-Plan_Unidad', ['only' => ['create','store']]);
        $this->middleware('permission:Editar-Plan_Unidad', ['only' => ['edit','update']]);
        $this->middleware('permission:Borrar-Plan_Unidad', ['only' => ['destroy']]);
    }*/
    public function index()
    {
        $planUnidades = PlanUnidade::getAll();
        $planTemarios = PlanTemario::all();
        return view('plan-unidades.index', compact('planUnidades', 'planTemarios'))
            ->with('i', (request()->input('page', 1) - 1) * $planUnidades->perPage());
    }

    public function create()
    {
        $planUnidade = new PlanUnidade();
        return view('plan-unidades.create', compact('planUnidade'));
    }




    public function store(Request $request)
    {
        $planUnidade = PlanUnidade::create($request->all());
        //$temario = PlanTemario::findOrFail($planUnidade->id_temario);
        return redirect()->back();
        //$temarioC = new PlanTemarioController();
        //return $temarioC->show($temario->id_materia);
        //return redirect()->route('plan-unidades.index')->with('success', 'Plan Unidades created successfully.');
    }

    public function edit($id_unidad)
    {
        $planUnidade = PlanUnidade::find($id_unidad);
        return redirect()->back()->with(['editUnidad' => true, "dataUnidad" => $planUnidade]);
    }


    public function update(Request $request, PlanUnidade $planUnidade)
    {
        $planUnidade->update($request->all());
        $temario = PlanTemario::findOrFail($planUnidade->id_temario);
        $temarioC = new PlanTemarioController();
        return redirect()->back();
        //return $temarioC->show($temario->id_materia);
    }


    public function destroy($id)
    {
        $planUnidade = PlanUnidade::find($id)->delete();
        return redirect()->back();
    }

    public function show($id_materia)
    {
        $datos_mat1 = PlanTemario::datos_m($id_materia);
        $subtemas1 = PlanTemario::temas2($id_materia);
        return redirect()->back()->with(['showUnidad' => true, "datos_subtemas1" => $subtemas1, "datos_materia1" => $datos_mat1]);
    }




}
