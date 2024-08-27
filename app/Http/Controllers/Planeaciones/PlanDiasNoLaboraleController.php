<?php

namespace App\Http\Controllers\Planeaciones;

use App\Http\Controllers\Controller;
use App\Models\GnralPeriodo;
use App\Models\Planeaciones\PlanDiasNoLaborale;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PlanDiasNoLaboraleController extends Controller
{
/*function __construct()
    {
        $this->middleware('permission:Ver-Días-No-laborables|Crear-Días-No-laborables|Editar-Días-No-laborables|Borrar-Días-No-laborables',['only' => ['index']]);
        $this->middleware('permission:Crear-Días-No-laborables', ['only' => ['create','store']]);
        $this->middleware('permission:Editar-Días-No-laborables', ['only' => ['edit','update']]);
        $this->middleware('permission:Borrar-Días-No-laborables', ['only' => ['destroy']]);
    }*/
    public function index()
    {
        $planDiasNoLaborales = PlanDiasNoLaborale::all();
        $periodos = GnralPeriodo::all();
        return view('plan-dias-no-laborale.index', compact('planDiasNoLaborales','periodos'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $planDiasNoLaborale = new PlanDiasNoLaborale();
        $periodos = GnralPeriodo::all();
        return view('plan-dias-no-laborale.create', compact('periodos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        //request()->validate(PlanDiasNoLaborale::$rules);
        $planDiasNoLaborale = PlanDiasNoLaborale::create($request->all());
        return redirect()->route('dias_vacaciones.index')
            ->with('successLaborales', ' Creado Correctamente');

    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        $planDiasNoLaborale = PlanDiasNoLaborale::find($id);

        return view('dias_vacaciones.show', compact('planDiasNoLaborale'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id_fecha)
    {
        $planDiasNoLaborale = PlanDiasNoLaborale::find($id_fecha);
        return redirect()->back()->with('editLaborales', $planDiasNoLaborale);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param \App\Models\Planeaciones\PlanDiasNoLaborale $planDiasNoLaborale
     * @return Response
     */
    public function update(Request $request, PlanDiasNoLaborale $planDiasNoLaborale)
    {
        //request()->validate(PlanDiasNoLaborale::$rules);
        $planDiasNoLaborale->update($request->all());
        return redirect()->route('dias_vacaciones.index')
            ->with('successLaborales', 'Actualizado Correctamente ');
    }

    /**
     * @param int $id
     * @return RedirectResponse
     * @throws Exception
     */
    public function destroy($id)
    {
        $planDiasNoLaborale = PlanDiasNoLaborale::find($id)->delete();
        return redirect()->route('dias_vacaciones.index')
            ->with('successLaborales', 'Eliminado Correctamente');
    }
}
