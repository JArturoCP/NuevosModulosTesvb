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
    /*function __construct()
    {
        $this->middleware('permission:Ver-Plan_Estrategia|Crear-Plan_Estrategia|Editar-Plan_Estrategia|Borrar-Plan_Estrategia',['only' => ['index']]);
        $this->middleware('permission:Crear-Plan_Estrategia', ['only' => ['create','store']]);
        $this->middleware('permission:Editar-Plan_Estrategia', ['only' => ['edit','update']]);
        $this->middleware('permission:Borrar-Plan_Estrategia', ['only' => ['destroy']]);
    }*/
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
