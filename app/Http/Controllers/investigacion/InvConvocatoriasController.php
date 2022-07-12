<?php

namespace App\Http\Controllers\investigacion;

use App\Http\Controllers\Controller;
use App\Models\investigacion\InvConvocatoria;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;

class InvConvocatoriasController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $convocatorias=InvConvocatoria::all();
        return view('investigacion.convocatorias.index',compact('convocatorias'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('investigacion.convocatorias.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $datosConvocatorias = request()->except('_token');

        InvConvocatoria::insert($datosConvocatorias);
        Toastr::success('Registro guardado correctamente','Exito');
        return redirect()->route('convocatorias.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InvConvocatoria  $InvConvocatoria
     * @return \Illuminate\Http\Response
     */
    public function show(InvConvocatoria $InvConvocatoria)
    {
        return view('investigacion.convocatorias.show');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InvConvocatoria  $InvConvocatoria
     * @return \Illuminate\Http\Response
     */
    public function edit(InvConvocatoria $InvConvocatoria)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InvConvocatoria  $InvConvocatoria
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InvConvocatoria $InvConvocatoria)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvConvocatoria  $InvConvocatoria
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvConvocatoria $convocatoria)
    {
        $convocatoria->delete();
        Toastr::success('Registro eliminado correctamente','Exito');
        
        return redirect('convocatorias');
    }
}
