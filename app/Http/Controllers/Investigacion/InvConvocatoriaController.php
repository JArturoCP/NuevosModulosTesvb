<?php

namespace App\Http\Controllers\Investigacion;

use App\Http\Controllers\Controller;
use App\Models\investigacion\InvConvocatoria;
use Illuminate\Http\Request;
use App\Models\investigacion\InvEstadoconv;
use Brian2694\Toastr\Facades\Toastr;

class InvConvocatoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        $this->middleware('permission:Investigacion Ver Convocatoria|Investigacion Crear Convocatoria|Investigacion Editar Convocatoria|Investigacion Borrar Convocatoria', ['only' => ['index']]);
        $this->middleware('permission:Investigacion Crear Convocatoria', ['only' => ['create', 'store']]);
        $this->middleware('permission:Investigacion Editar Convocatoria', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Investigacion Borrar Convocatoria', ['only' => ['destroy']]);
    }

    public function index()
    {
        $convocatorias = InvConvocatoria::with('estadoconv')->withoutTrashed()->get();
        $allestados=InvEstadoconv::all();

        $estados = InvEstadoconv::join('inv_convocatorias', 'inv_estadoconv.id_estado', '=', 'inv_convocatorias.id_estado')
    ->select('inv_estadoconv.desc_estado')
    ->get()
    ->pluck('desc_estado')
    ->implode(', ');

        //dd($convocatorias);

        return view('investigacion.convocatorias.index',compact('convocatorias','estados','allestados'));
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
        request()->validate(InvConvocatoria::$rules);


        $datosConvocatorias = request()->except('_token', 'mode');

        InvConvocatoria::insert($datosConvocatorias);

        Toastr::success('Registro guardado correctamente','Exito');

        return redirect()->route('investigacion-g-convocatoria.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InvConvocatoria  $InvConvocatoria
     * @return \Illuminate\Http\Response
     */
    public function show(InvConvocatoria $InvConvocatoria)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InvConvocatoria $InvConvocatoria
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
     * @param  \App\Models\InvConvocatoria InvConvocatoria
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InvConvocatoria $investigacion_g_convocatorium)
    {
        request()->validate(InvConvocatoria::$rules);

        $datoConvocatoria = request()->except(['_token','_method', 'id_convocatoria']);

        $investigacion_g_convocatorium->update($datoConvocatoria);
        Toastr::success('Registro editado correctamente','Exito');

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvConvocatoria  $InvConvocatoria
     * @return \Illuminate\Http\Response
     */

    public function destroy(InvConvocatoria $investigacion_g_convocatorium)
    {
        // Verificar si tiene protocolos relacionados
        if ($investigacion_g_convocatorium->protocolos->count() == 0) {
            // SoftDeletes elimina el registro marcándolo como eliminado
            $investigacion_g_convocatorium->delete();

            Toastr::success('Registro eliminado correctamente', 'Exito');
        } else {
            // Si tiene relaciones no permite eliminar
            Toastr::warning('El registro no puede ser eliminado, ya que se encuentran protocolos registros relacionados.');
        }

        return redirect()->route('investigacion-g-convocatoria.index');
    }


}
