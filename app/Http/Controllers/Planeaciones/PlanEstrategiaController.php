<?php

namespace App\Http\Controllers\Planeaciones;

use App\Http\Controllers\Controller;
use App\Models\Planeaciones\PlanEstrategia;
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
        $this->middleware('permission:Planeacion Ver Estrategias|Planeacion Crear Estrategias|Planeacion Editar Estrategias|Planeacion Borrar Estrategias', ['only' => ['index']]);
        $this->middleware('permission:Planeacion Crear Estrategias', ['only' => ['create', 'store']]);
        $this->middleware('permission:Planeacion Editar Estrategias', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Planeacion Borrar Estrategias', ['only' => ['destroy']]);
    }

    public function index()
    {
        $planEstrategias = PlanEstrategia::paginate();

        return view('planeaciones.plan-estrategia.index', compact('planEstrategias'))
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
        return view('plan-estrategia.create', compact('planEstrategia'));
        //return view('plan-estrategia.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function store(Request $request, PlanTemarioController $id_temario, PlanUnidadeController $id_unidad)
    {
        request()->validate(PlanEstrategia::$rules);

        // Crear la nueva estrategia
        $planEstrategia = PlanEstrategia::create([
            'estrategias' => $request->input('estrategias'), // Obtener solo el valor de "estrategias"
        ]);

        // Redireccionar a la vista de índice de estrategias
        return redirect()->route('plan-estrategia.index')->with('success', 'Estrategia creada exitosamente!');
    }



    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function show($id_estrategia)
    {
        $planEstrategia = PlanEstrategia::find($id_estrategia);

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
        return view('plan-estrategia.edit', compact('planEstrategia'));
    }



    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param PlanEstrategia $planEstrategia
     * @return RedirectResponse
     */
    public function update(Request $request, PlanEstrategia $planEstrategia)
    {
        request()->validate(PlanEstrategia::$rules);

        $planEstrategia->update($request->all());

        return redirect()->route('plan-estrategia.index')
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
        return redirect()->route('plan-estrategia.index')
            ->with('success', 'Estrategia Eliminada Correctamente!');
    }

}
