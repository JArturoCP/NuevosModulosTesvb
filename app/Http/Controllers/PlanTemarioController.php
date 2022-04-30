<?php

namespace App\Http\Controllers;

use App\Models\GnralMaterias;
use App\Models\PlanTemario;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\PlanUnidade;
use Illuminate\Http\Response;

class PlanTemarioController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $planTemarios = PlanTemario::getAll();
        $gnral_materias = GnralMaterias::all();

        // $datos_materia = PlanTemario::datos_m('$id_materia');
        return view('plan-temarios.index', compact('planTemarios', 'gnral_materias'))
            ->with('i', (request()->input('page', 1) - 1) * $planTemarios->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $planTemario = new PlanTemario;
        return view('plan-temarios.create', compact('planTemario'));


    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        request()->validate(PlanTemario::$rules);

        $planTemario = PlanTemario::create($request->all());

        return redirect()->route('plan-temarios.index')
            ->with('success', 'Temario Creado Correctamente');
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return Response
     */
    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        $planTemario = PlanTemario::find($id);
        return redirect("reticulas")
            ->with('edit', $planTemario);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param PlanTemario $planTemario
     * @return Response
     */
    public function update(Request $request, PlanTemario $planTemario)
    {
        request()->validate(PlanTemario::$rules);
        $planTemario->update($request->all());
        return $this->show($planTemario->id_materia);
        //return redirect()->back()->with('success', 'Temario Actualizado Correctamente');
    }

    /**
     * @param int $id
     * @return RedirectResponse
     * @throws Exception
     */
    public function destroy($id)
    {
        $planTemario = PlanTemario::find($id)->delete();

        return redirect()->route('plan-temarios.index')
            ->with('success', 'Temario Eliminado Correctamente');
    }

    public function show($id_materia)
    {
        $datos_mat = PlanTemario::datos_m($id_materia);
        $subtemas = PlanTemario::temas($id_materia);
        $planUnidades = PlanUnidade::porMat($id_materia);
        //return compact('datos_mat','subtemas', 'planUnidades');
        return redirect()->back()->with(['showTemarios' => true, 'showSubtemas' => true, 'createUnidad' => true,
            'indexSubtemas' => true, "datos_subtemas" => $subtemas, "datos_materia" => $datos_mat, "unidades" => $planUnidades]);
    }


}
