<?php

namespace App\Http\Controllers;

use App\Models\PlanTemario;
use App\Models\PlanUnidade;
use Illuminate\Http\Request;

class PlanUnidadeController extends Controller
{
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
        $temario = PlanTemario::findOrFail($planUnidade->id_temario);
        $temarioC = new PlanTemarioController();
        return $temarioC->show($temario->id_materia);
        //return redirect()->route('plan-unidades.index')->with('success', 'Plan Unidades created successfully.');
    }

    public function edit($id_unidad)
    {
        $planUnidade = PlanUnidade::find($id_unidad);
        return redirect()->back()
            ->with(['editUnidad' => true, "editunidad" => $planUnidade]);
    }


    public function update(Request $request, PlanUnidade $planUnidade)
    {
        $planUnidade->update($request->all());
        $temario = PlanTemario::findOrFail($planUnidade->id_temario);
        $temarioC = new PlanTemarioController();
        return $temarioC->show($temario->id_materia);
    }


    public function destroy($id)
    {
        $planUnidade = PlanUnidade::find($id)->delete();
        return redirect()->route('plan-unidades.index')
            ->with('success', 'Plan Unidad deleted successfully');
    }

    public function show($id_materia)
    {
         $datos_mat1 = PlanTemario::datos_m($id_materia);
        $subtemas1 = PlanTemario::temas($id_materia);
        return redirect()->back()->with(['showUnidad' => true, "datos_subtemas1" => $subtemas1, "datos_materia1" => $datos_mat1]);
    }


}
