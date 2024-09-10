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
        // Validar los datos aquí si es necesario
        $planUnidade = PlanUnidade::create($request->all());

        // Guardar el ID de la unidad en la sesión para mantenerla abierta
        session()->flash('unidad_abierta', $planUnidade->id);

        // Redirigir de vuelta a la vista principal, manteniendo la unidad abierta
        return redirect()->back()->with('success', 'Unidad creada correctamente.');
    }

    public function edit($id_unidad)
    {
        $planUnidade = PlanUnidade::find($id_unidad);

        // Almacenar el estado de apertura del modal en la sesión
        session()->flash('abrir_modal_editar', true);
        session()->flash('dataUnidad', $planUnidade);

        return redirect()->back();
    }

    public function update(Request $request, PlanUnidade $planUnidade)
    {
        // Validar los datos aquí si es necesario
        $planUnidade->update($request->all());

        // Mantener la unidad abierta después de la actualización
        session()->flash('unidad_abierta', $planUnidade->id);

        return redirect()->back()->with('success', 'Unidad actualizada correctamente.');
    }

    public function destroy($id)
    {
        $planUnidade = PlanUnidade::find($id);

        if ($planUnidade) {
            $planUnidade->delete();
        }

        return redirect()->back()->with('success', 'Unidad eliminada correctamente.');
    }

    public function show($id_materia)
    {
        $datos_mat1 = PlanTemario::datos_m($id_materia);
        $subtemas1 = PlanTemario::temas2($id_materia);

        session()->flash('showUnidad', true);
        session()->flash('datos_subtemas1', $subtemas1);
        session()->flash('datos_materia1', $datos_mat1);

        return redirect()->back();
    }
}
