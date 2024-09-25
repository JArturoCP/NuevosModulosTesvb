<?php

namespace App\Http\Controllers\Planeaciones;

use App\Http\Controllers\Controller;
use App\Models\Planeaciones\PlanSubtema;
use App\Models\Planeaciones\PlanTemario;
use App\Models\Planeaciones\PlanUnidade;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PlanSubtemaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    //function __construct()
    //{
    //   $this->middleware('permission:ver-Plan_Subtema|crear-Plan_Subtema|editar-Plan_Subtema|borrar-Plan_Subtema',['only' => ['index']]);
    //     $this->middleware('permission:crear-Plan_Subtema', ['only' => ['create','store']]);
    //    $this->middleware('permission:editar-Plan_Subtema', ['only' => ['edit','update']]);
    //    $this->middleware('permission:borrar-Plan_Subtema', ['only' => ['destroy']]);
    // }
    public function index()
    {
        $planSubtemas = PlanSubtema::getAll();
        $planUnidades = PlanUnidade::all();
        return view('plan-subtemas.index', compact('planSubtemas', 'planUnidades'))
            ->with('i', (request()->input('page', 1) - 1) * $planSubtemas->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $planSubtema = new PlanSubtema();
        //return redirect()->back()->with(['showSubtemas' => true]);
        return view('plan-subtemas.create', compact('planSubtema'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => [
                'required',
                'string',
                'max:255',
                \Illuminate\Validation\Rule::unique('plan_subtemas')
                    ->where(function ($query) use ($request) {
                        return $query->where('id_unidad', $request->id_unidad);
                    }),
            ],
            'id_unidad' => 'required|exists:plan_unidades,id_unidad'
        ]);

        $id_unidad = $request->id_unidad;
        PlanSubtema::create($request->all());

        $request->session()->put('unidad_abierta', $id_unidad);

        return redirect()->back()->with(["success" => 'Subtema Agregado Exitosamente', 'id' => $id_unidad]);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function show(Request $request, $id_materia)
    {
        $datos_mat = PlanTemario::datos_m($id_materia);
        $subtemas = PlanTemario::temas($id_materia);
        return redirect()->back()->with(['showSubtemas' => true, "subtemas" => $subtemas, "materia" => $datos_mat]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id_subtema)
    {
        $planSubtema = PlanSubtema::find($id_subtema);
        return redirect()->back()->with(['editSubtema' => true, "subtema" => $planSubtema]);
        //return view('plan-subtemas.edit', compact('planSubtema'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param PlanSubtema $planSubtema
     * @return Response
     */
    public function update(Request $request, PlanSubtema $planSubtema)
    {
        $planSubtema->update($request->all());
        return redirect()->back()->with('success','Subtema Actualizado Correctamente');
        // $planUnidad = PlanUnidade::findOrFail($planSubtema->id_unidad);
        //$plantemario = PlanTemario::findOrFail($planUnidad->id_temario);
        //$temario = new PlanTemarioController();
        //return $temario->show($plantemario->id_materia);
        //return redirect()->route('reticulas.index')->with('success', 'PlanSubtema updated successfully');
    }

    /**
     * @param int $id
     * @return RedirectResponse
     * @throws Exception
     */
    public function destroy($id)
    {
        $planSubtema = PlanSubtema::find($id)->delete();
        return redirect()->back()->with('success', 'Subtema Eliminado Correctamente');
    }

    public function createSubtema($id_unidad){
        $planSubtema = new PlanSubtema();
        $unidad = PlanUnidade::findOrFail($id_unidad);

        return redirect()->back()->with([
            'showSubtemas' => true,
            'unidad' => $unidad,
            'createSubtema' => true,
            'unidad_abierta' => $id_unidad
        ]);
    }


}
