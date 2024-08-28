<?php

namespace App\Http\Controllers\Investigacion;

use App\Models\investigacion\InvValor;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class InvValorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        $this->middleware('permission:Investigacion Ver Valor|Investigacion Crear Valor|Investigacion Editar Valor|Investigacion Borrar Valor', ['only' => ['index']]);
        $this->middleware('permission:Investigacion Crear Valor', ['only' => ['create', 'store']]);
        $this->middleware('permission:Investigacion Editar Valor', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Investigacion Borrar Valor', ['only' => ['destroy']]);
    }

    public function index()
    {
        $valores = InvValor::all();
        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
        ];
        return view('investigacion.valores.index',['breadcrumbs' => $breadcrumbs, 'valores' => $valores]);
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
        request()->validate(InvValor::$rules);

        $datosResultado = request()->except('_token', 'mode');

        InvValor::insert($datosResultado);
        Toastr::success('Registro guardado correctamente','Exito');

        return redirect()->route('investigacion-jd-valor.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InvValor  $InvValor
     * @return \Illuminate\Http\Response
     */
    public function show(InvValor $investigacion_jd_valor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InvValor  $InvValor
     * @return \Illuminate\Http\Response
     */
    public function edit(InvValor $investigacion_jd_valor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InvValor  $InvValor
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InvValor $investigacion_jd_valor)
    {
        request()->validate(InvValor::$rules);

        $datosValor = request()->except(['_token','_method']);

        $investigacion_jd_valor->update($datosValor);
        Toastr::success('Registro editado correctamente','Exito');

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvValor  $InvValor
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvValor $investigacion_jd_valor)
    {
        if($investigacion_jd_valor->aspectosValores->count() == '0')
        {
            $investigacion_jd_valor->delete();
            Toastr::success('Registro eliminado correctamente','Exito');
        }
        else {
            Toastr::warning('El registro no puede ser eliminado, ya que se encuentran registros relacionados.');
        }
        return redirect('investigacion-jd-valor');
    }
}
