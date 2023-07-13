<?php

namespace App\Http\Controllers;

use App\Models\GnralPeriodo;
use App\Models\PlanEstrategia;
use App\Models\PlanProducto;
use App\Models\PlanTemario;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PlanEstrategiaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    function __construct()
    {
        $this->middleware('permission:Ver-Plan_Estrategia|Crear-Plan_Estrategia|Editar-Plan_Estrategia|Borrar-Plan_Estrategia',['only' => ['index']]);
        $this->middleware('permission:Crear-Plan_Estrategia', ['only' => ['create','store']]);
        $this->middleware('permission:Editar-Plan_Estrategia', ['only' => ['edit','update']]);
        $this->middleware('permission:Borrar-Plan_Estrategia', ['only' => ['destroy']]);
    }
    public function index()
    {
        $planEstrategias = PlanEstrategia::paginate();

        return view('plan-estrategia.index', compact('planEstrategias'))
            ->with('i', (request()->input('page', 1) - 1) * $planEstrategias->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $planEstrategia = new PlanEstrategia();
       // return redirect()->back()->with(['CreaEstra' => true]);
        return view('plan-estrategia.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function store(Request $request,PlanTemarioController $id_temario,PlanUnidadeController $id_unidad,)
    {
        request()->validate(PlanEstrategia::$rules);
        $planEstrategia = PlanEstrategia::create($request->all());
        $grupo = $request->input('grupo'); // Obtener el valor de "grupo" de la solicitud

        $parameters = [
            'id_temario' => $request->id_temario,
            'id_unidad' => $request->id_unidad,
            'grupo' => $request->grupo
        ];


        return redirect()->action(
            [PlaneacionController::class, 'editPlanea'],
            $parameters
        );
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        $planEstrategia = PlanEstrategia::find($id);

        return view('plan-estrategia.show', compact('planEstrategia'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id_estrategia)
    {
        $planEstrategia = PlanEstrategia::find($id_estrategia);
        return redirect("plan-estrategias")
            ->with('edit', $planEstrategia);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param PlanEstrategia $planEstrategia
     * @return Response
     */
    public function update(Request $request, PlanEstrategia $planEstrategia)
    {
        request()->validate(PlanEstrategia::$rules);

        $planEstrategia->update($request->all());

        return redirect()->route('plan-estrategias.index')
            ->with('success', 'Estrategia Actualizada Correctamente!');
    }

    /**
     * @param int $id
     * @return RedirectResponse
     * @throws Exception
     */
    public function destroy($id)
    {
        $planEstrategia = PlanEstrategia::find($id)->delete();
        return redirect()->route('plan-estrategias.index')
            ->with('success', 'Estrategia Eliminada Correctamente!');
    }

}
