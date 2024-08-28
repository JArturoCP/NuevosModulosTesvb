<?php

namespace App\Http\Controllers\Investigacion;

use App\Models\investigacion\InvResultado;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class InvResultadoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        $this->middleware('permission:Investigacion Ver Resultado|Investigacion Crear Resultado|Investigacion Editar Resultado|Investigacion Borrar Resultado', ['only' => ['index']]);
        $this->middleware('permission:Investigacion Crear Resultado', ['only' => ['create', 'store']]);
        $this->middleware('permission:Investigacion Editar Resultado', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Investigacion Borrar Resultado', ['only' => ['destroy']]);
    }

    public function index()
    {
        $resultados = InvResultado::all();
        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
        ];
        return view('investigacion.resultados.index',['breadcrumbs' => $breadcrumbs, 'resultados' => $resultados]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(InvResultado::$rules);

        $datosResultado = request()->except('_token', 'mode');

        InvResultado::create($datosResultado);
        Toastr::success('Registro guardado correctamente','Exito');

        return redirect()->route('investigacion-jd-resultado.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InvResultado  $InvResultado
     * @return \Illuminate\Http\Response
     */
    public function show(InvResultado $investigacion_jd_resultado)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InvResultado  $InvResultado
     * @return \Illuminate\Http\Response
     */
    public function edit(InvResultado $investigacion_jd_resultado)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InvResultado  $InvResultado
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InvResultado $investigacion_jd_resultado)
    {
        request()->validate(InvResultado::$rules);

        $datosResultado = request()->except(['_token','_method']);

        $investigacion_jd_resultado->update($datosResultado);
        Toastr::success('Registro editado correctamente','Exito');

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvResultado  $InvResultado
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvResultado $investigacion_jd_resultado)
    {
        if($investigacion_jd_resultado->evaluaciones == null)
        {
            $investigacion_jd_resultado->delete();
            Toastr::success('Registro eliminado correctamente','Exito');
        }
        else {
            Toastr::warning('El registro no puede ser eliminado, ya que se encuentran registros relacionados.');
        }
        return redirect('investigacion-jd-resultado');
    }
}
