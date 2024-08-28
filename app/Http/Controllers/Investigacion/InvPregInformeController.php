<?php

namespace App\Http\Controllers\Investigacion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\investigacion\InvPregInforme;

class InvPregInformeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    function __construct()
    {
        $this->middleware('permission:Investigacion Ver Preguntas Informe|Investigacion Crear Preguntas Informe|Investigacion Editar Preguntas Informe|Investigacion Borrar Preguntas Informe', ['only' => ['index', 'show']]);
        $this->middleware('permission:Investigacion Crear Preguntas Informe', ['only' => ['create', 'store']]);
        $this->middleware('permission:Investigacion Editar Preguntas Informe', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Investigacion Borrar Preguntas Informe', ['only' => ['destroy']]);
    }


    public function index()
    {
        $preguntas = InvPregInforme::all();
        return view('investigacion.preguntas.index', compact('preguntas'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('investigacion.preguntas.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required',
        ]);

        InvPregInforme::create($request->all());

        return redirect()->route('preguntas-informe.index')->with('success', 'Pregunta creada exitosamente');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $pregunta = InvPregInforme::findOrFail($id);
        return view('investigacion.preguntas.edit', compact('pregunta'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'descripcion' => 'required',
        ]);

        $pregunta = InvPregInforme::findOrFail($id);
        $pregunta->update($request->all());

        return redirect()->route('preguntas-informe.index')->with('success','Pregunta actualizada exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $pregunta = InvPregInforme::findOrFail($id);
        $pregunta->delete();

        return redirect()->route('preguntas-informe.index')->with('success', 'Pregunta eliminada exitosamente');
    }

}
