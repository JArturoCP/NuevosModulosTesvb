<?php

namespace App\Http\Controllers\Investigacion;

use App\Http\Controllers\Controller;
use App\Models\investigacion\InvPeriodoEnvioInf;
use Brian2694\Toastr\Facades\Toastr;
use Carbon\Carbon;
use Illuminate\Http\Request;

class InvPeriodoEnvioInfController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    function __construct()
    {
        $this->middleware('permission:Investigacion Ver Periodo Envio|Investigacion Crear Periodo Envio|Investigacion Editar Periodo Envio|Investigacion Borrar Periodo Envio', ['only' => ['index', 'show']]);
        $this->middleware('permission:Investigacion Crear Periodo Envio', ['only' => ['create', 'store']]);
        $this->middleware('permission:Investigacion Editar Periodo Envio', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Investigacion Borrar Periodo Envio', ['only' => ['destroy']]);
    }


    public function index()
    {
        $inv_periodo_envio_inf = InvPeriodoEnvioInf::get();

        return view('investigacion.periodo_informes.index',compact('inv_periodo_envio_inf'));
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
        $request->validate([
            'fecha_inicial' => 'required',
            'fecha_final' => 'required',
            'observacion_periodo' => 'required',
        ]);

        $InvPeriodo = InvPeriodoEnvioInf::create([
            "fecha_inicio" => $request->fecha_inicial,
            "fecha_fin" => $request->fecha_final,
            "observacion" => $request->observacion_periodo
        ]);

        Toastr::success('Registro guardado correctamente', 'Exito');
        return redirect()->route('periodos-informes.index');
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
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        //dd($request->all());

        $request->validate([
            'fecha_inicial' => 'required',
            'fecha_final' => 'required',
            'observacion_periodo' => 'required',
        ]);

        InvPeriodoEnvioInf::where('id_periodo_envio_inf',$request->id_periodo_envio_inf)->update([
            "fecha_inicio" => $request->fecha_inicial,
            "fecha_fin" => $request->fecha_final,
            "observacion" => $request->observacion_periodo
        ]);

        Toastr::success('Registro editado correctamente','Exito');
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $periodo = InvPeriodoEnvioInf::where('id_periodo_envio_inf',$id)->delete();

        Toastr::success('El periodo ha sido eliminado correctamente','Exito');
        return redirect()->back();
    }
}
