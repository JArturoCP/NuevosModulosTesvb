<?php

<<<<<<<< HEAD:app/Http/Controllers/GnralAnalisisContextoController.php
namespace App\Http\Controllers;

use App\Models\GnralAnalisisContexto;
use Illuminate\Http\Request;

class GnralAnalisisContextoController extends Controller
========
namespace App\Http\Controllers\investigacion;

use App\Models\investigacion\InvEvidencia;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class InvEvidenciaController extends Controller
>>>>>>>> origin/dev-investigacion:app/Http/Controllers/investigacion/InvEvidenciaController.php
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $discapacidad = new GnralAnalisisContexto();
        return view('ejes.create', compact('discapacidad'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(InvEvidencia::$rules);
        
        $datosEvidencia = request()->except('_token', 'mode_evidencia');

        InvEvidencia::insert($datosEvidencia);
        Toastr::success('Registro guardado correctamente','Exito');

        return redirect()->route('investigacion-jd-productose.index');
    }

    /**
     * Display the specified resource.
     *
<<<<<<<< HEAD:app/Http/Controllers/GnralAnalisisContextoController.php
     * @param  \App\Models\GnralAnalisisContexto  $gnralAnalisisContexto
     * @return \Illuminate\Http\Response
     */
    public function show(GnralAnalisisContexto $gnralAnalisisContexto)
========
     * @param  \App\Models\InvEvidencia  $InvEvidencia
     * @return \Illuminate\Http\Response
     */
    public function show(InvEvidencia $evidencia)
>>>>>>>> origin/dev-investigacion:app/Http/Controllers/investigacion/InvEvidenciaController.php
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
<<<<<<<< HEAD:app/Http/Controllers/GnralAnalisisContextoController.php
     * @param  \App\Models\GnralAnalisisContexto  $gnralAnalisisContexto
     * @return \Illuminate\Http\Response
     */
    public function edit(GnralAnalisisContexto $gnralAnalisisContexto)
========
     * @param  \App\Models\InvEvidencia  $InvEvidencia
     * @return \Illuminate\Http\Response
     */
    public function edit(InvEvidencia $evidencia)
>>>>>>>> origin/dev-investigacion:app/Http/Controllers/investigacion/InvEvidenciaController.php
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
<<<<<<<< HEAD:app/Http/Controllers/GnralAnalisisContextoController.php
     * @param  \App\Models\GnralAnalisisContexto  $gnralAnalisisContexto
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, GnralAnalisisContexto $gnralAnalisisContexto)
========
     * @param  \App\Models\InvEvidencia $InvEvidencia
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_evidencia)
>>>>>>>> origin/dev-investigacion:app/Http/Controllers/investigacion/InvEvidenciaController.php
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
<<<<<<<< HEAD:app/Http/Controllers/GnralAnalisisContextoController.php
     * @param  \App\Models\GnralAnalisisContexto  $gnralAnalisisContexto
     * @return \Illuminate\Http\Response
     */
    public function destroy(GnralAnalisisContexto $gnralAnalisisContexto)
========
     * @param  \App\Models\InvEvidencia  $InvEvidencia
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvEvidencia $investigacion_jd_evidencium)
>>>>>>>> origin/dev-investigacion:app/Http/Controllers/investigacion/InvEvidenciaController.php
    {
        $investigacion_jd_evidencium ->delete();
        Toastr::success('Registro eliminado correctamente','Exito');

        return redirect('investigacion-jd-productose');
    }
}
