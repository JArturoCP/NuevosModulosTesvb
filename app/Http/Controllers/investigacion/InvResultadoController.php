<?php

namespace App\Http\Controllers\investigacion;

use App\Models\investigacion\InvResultado;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;

class InvResultadoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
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
        return view('investigacion.resultados.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $customMessages = [
            'descripcion_a.required' => 'El campo es obligatorio.',
        ];

        request()->validate(InvResultado::$rules, $customMessages);
        
        $datosResultado = request()->except('_token', 'mode');

        InvResultado::insert($datosResultado);
        Toastr::success('Registro guardado correctamente','Exito');

        return redirect()->route('investigacion-resultado.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InvResultado  $InvResultado
     * @return \Illuminate\Http\Response
     */
    public function show(InvResultado $investigacion_resultado)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InvResultado  $InvResultado
     * @return \Illuminate\Http\Response
     */
    public function edit(InvResultado $investigacion_resultado)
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
    public function update(Request $request, InvResultado $investigacion_resultado)
    {
        $customMessages = [
            'descripcion_a.required' => 'El campo es obligatorio.',
        ];

        request()->validate(InvResultado::$rules, $customMessages);
        
        $datosResultado = request()->except(['_token','_method']);

        $investigacion_resultado->update($datosResultado);
        Toastr::success('Registro editado correctamente','Exito');

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvResultado  $InvResultado
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvResultado $investigacion_resultado)
    {
        if($investigacion_resultado->evaluaciones == null)
        {
            $investigacion_resultado->delete();
            Toastr::success('Registro eliminado correctamente','Exito');
        }
        else {
            Toastr::warning('El registro no puede ser eliminado, ya que se encuentran registros relacionados.');
        }
        return redirect('investigacion-resultado');

    }
}
