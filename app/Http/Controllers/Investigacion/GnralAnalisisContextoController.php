<?php

namespace App\Http\Controllers\Investigacion;


use App\Http\Controllers\Controller;
use App\Models\GnralAnalisisContexto;
use App\Models\investigacion\InvEvidencia;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class GnralAnalisisContextoController extends Controller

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
     * @param  \App\Models\GnralAnalisisContexto  $gnralAnalisisContexto
     * @return \Illuminate\Http\Response
     */
    public function show(GnralAnalisisContexto $gnralAnalisisContexto)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\GnralAnalisisContexto  $gnralAnalisisContexto
     * @return \Illuminate\Http\Response
     */
    public function edit(GnralAnalisisContexto $gnralAnalisisContexto)
{

}

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\GnralAnalisisContexto  $gnralAnalisisContexto
     * @return \Illuminate\Http\Response
     */

    public function update(Request $request, $id_evidencia)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\GnralAnalisisContexto  $gnralAnalisisContexto
     * @return \Illuminate\Http\Response
     */

    public function destroy(InvEvidencia $investigacion_jd_evidencium)
    {
        $investigacion_jd_evidencium ->delete();
        Toastr::success('Registro eliminado correctamente','Exito');

        return redirect('investigacion-jd-productose');
    }
}
