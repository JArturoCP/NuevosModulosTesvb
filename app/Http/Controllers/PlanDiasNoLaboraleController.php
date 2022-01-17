<?php

namespace App\Http\Controllers;

use App\Models\PlanDiasNoLaborale;

use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PlanDiasNoLaboraleController extends Controller
{
    public function index()
    {
        $planDiasNoLaborales = PlanDiasNoLaborale::getAll();
        return view('plan-dias-no-laborale.index', compact('planDiasNoLaborales'))
            ->with('i', (request()->input('page', 1) - 1) * $planDiasNoLaborales->perPage());
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $planDiasNoLaborale = new PlanDiasNoLaborale();
        return view('plan-dias-no-laborale.create', compact('planDiasNoLaborale'));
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
        return redirect()->route('plan-dias-no-laborale.index')
            ->with('success', ' Creado Correctamente');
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
        return view('plan-dias-no-laborale.show', compact('planDiasNoLaborale'));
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
        return redirect("plan-dias-no-laborale")
            ->with('edit', $planDiasNoLaborale);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param PlanDiasNoLaborale $planDiasNoLaborale
     * @return Response
     */
    public function update(Request $request, PlanDiasNoLaborale $planDiasNoLaborale)
    {
        //request()->validate(PlanDiasNoLaborale::$rules);
        $planDiasNoLaborale->update($request->all());
        return redirect()->route('plan-dias-no-laborale.index')
            ->with('success', 'Actualizado Correctamente ');
    }

    /**
     * @param int $id
     * @return RedirectResponse
     * @throws Exception
     */
    public function destroy($id)
    {
        $planDiasNoLaborale = PlanDiasNoLaborale::find($id)->delete();
        return redirect()->route('plan-dias-no-laborale.index')
            ->with('success', 'Eliminado Correctamente');
    }
}
