<?php

namespace App\Http\Controllers\investigacion;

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

        return redirect()->route('investigacion-jefe-de-departamento-valor.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InvValor  $InvValor
     * @return \Illuminate\Http\Response
     */
    public function show(InvValor $investigacion_valor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InvValor  $InvValor
     * @return \Illuminate\Http\Response
     */
    public function edit(InvValor $investigacion_valor)
    {
        $investigacion_valor=InvValor::findOrfail($id_valor);

        return view('investigacion.valores.edit', compact('investigacion_valor'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InvValor  $InvValor
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InvValor $investigacion_valor)
    {
        request()->validate(InvValor::$rules);
        
        $datosValor = request()->except(['_token','_method']);

        $investigacion_valor->update($datosValor);
        Toastr::success('Registro editado correctamente','Exito');

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvValor  $InvValor
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvValor $investigacion_valor)
    {
        if($investigacion_valor->aspectosValores->count() == '0')
        {
            $investigacion_valor->delete();
            Toastr::success('Registro eliminado correctamente','Exito');
        }
        else {
            Toastr::warning('El registro no puede ser eliminado, ya que se encuentran registros relacionados.');
        }
        return redirect('investigador-jefe-de-departamento-valor');
    }
}
