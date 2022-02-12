<?php

namespace App\Http\Controllers;
use App\Models\PlanEstrategia;
use Illuminate\Http\Request;

class PlanEstrategiaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $planEstrategias = PlanEstrategia::paginate();

        return view('plan-estrategias.index', compact('planEstrategias'))
            ->with('i', (request()->input('page', 1) - 1) * $planEstrategias->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $planEstrategia = new PlanEstrategia();
        return view('plan-estrategia.create', compact('planEstrategia'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(PlanEstrategia::$rules);

        $planEstrategia = PlanEstrategia::create($request->all());

        return redirect()->route('plan-estrategias.index')
            ->with('success', 'Estrategia Creada oCrrectamente!.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $planEstrategia = PlanEstrategia::find($id);

        return view('plan-estrategia.show', compact('planEstrategia'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_estrategia)
    {
        $planEstrategia = PlanEstrategia::find($id_estrategia);

       return redirect("plan-estrategias")
            ->with('edit',$planEstrategia);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  PlanEstrategia $planEstrategia
     * @return \Illuminate\Http\Response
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
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id)
    {
        $planEstrategia = PlanEstrategia::find($id)->delete();

        return redirect()->route('plan-estrategias.index')
            ->with('success', 'Estrategia Eliminada Correctamente!');
    }
}
