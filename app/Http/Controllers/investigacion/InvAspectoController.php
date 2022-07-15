<?php

namespace App\Http\Controllers\investigacion;

use App\Http\Controllers\Controller;
use App\Models\investigacion\InvAspecto;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvAspectoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $aspectos = InvAspecto::all();
        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
        ];
        return view('investigacion.aspectos.index',['breadcrumbs' => $breadcrumbs, 'aspectos' => $aspectos]);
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
        $customMessages = [
            'descripcion_a.required' => 'El campo es obligatorio.',
        ];

        request()->validate(InvAspecto::$rules, $customMessages);
        
        $datosAspectos = request()->except('_token');

        InvAspecto::insert($datosAspectos);
        Toastr::success('Registro guardado correctamente','Exito');

        return redirect()->route('investigador-jefe-de-departamento-aspecto.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\investigacion\InvAspecto  $aspectos
     * @return \Illuminate\Http\Response
     */
    public function show(InvAspecto $aspectos)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\investigacion\InvAspecto  $aspectos
     * @return \Illuminate\Http\Response
     */
    public function edit(InvAspecto $investigacion_aspecto)
    {

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\investigacion\InvAspecto  $aspectos
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InvAspecto $investigacion_aspecto)
    {
        $customMessages = [
            'descripcion_a.required' => 'El campo es obligatorio.',
        ];

        request()->validate(InvAspecto::$rules, $customMessages);
        
        $datosAspecto = request()->except(['_token','_method']);

        $investigacion_aspecto->update($datosAspecto);
        Toastr::success('Registro editado correctamente','Exito');

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvAspecto  $aspectos
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvAspecto $investigacion_aspecto)
    {
        if($investigacion_aspecto->aspectosValores->count() == '0')
        {
            $investigacion_aspecto->delete();
            Toastr::success('Registro eliminado correctamente','Exito');
        }
        else {
            Toastr::warning('El registro no puede ser eliminado, ya que se encuentran registros relacionados.');
        }
        return redirect('investigador-jefe-de-departamento-aspecto');
    }

}
