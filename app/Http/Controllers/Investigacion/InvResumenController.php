<?php

namespace App\Http\Controllers\Investigacion;

use App\Http\Controllers\Controller;
use App\Models\investigacion\InvActividad;
use App\Models\investigacion\InvConvocatoria;
use App\Models\investigacion\InvProtocolo;
use App\Models\investigacion\InvProtprod;
use App\Models\investigacion\InvProyectoVinculacion;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class InvResumenController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    function __construct()
    {
        $this->middleware('permission:Investigacion Ver Resumen|Investigacion Crear Resumen|Investigacion Editar Resumen|Investigacion Borrar Resumen', ['only' => ['index']]);
        /*$this->middleware('permission:Investigacion Crear Resumen', ['only' => ['create', 'store']]);
        $this->middleware('permission:Investigacion Editar Resumen', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Investigacion Borrar Resumen', ['only' => ['destroy']]);*/
    }

    public function index(Request $request)
    {
        //dd($request->all());

        $protocolos = InvProtocolo::all();
        //dd($protocolos);

        if(empty($request->convocatorias)) {
            $protocolosAceptados = InvProtocolo::where('inv_protocolos.estado', 5)
                ->where("f_fin", ">=", now())
                ->get(['inv_protocolos.*']);
        }
        else
        {
            $protocolosAceptados = InvProtocolo::where('inv_protocolos.estado', 5)
                ->where("f_fin",">=", now())
                ->where('id_convocatoria',$request->convocatorias)
                ->get(['inv_protocolos.*']);
        }

        if(empty($request->convocatorias)) {
            $protocolosRechazados = InvProtocolo::where('inv_protocolos.estado', 6)
                ->where("f_fin", ">=", now())
                ->get(['inv_protocolos.*']);
        }
        else
        {
            $protocolosRechazados = InvProtocolo::where('inv_protocolos.estado', 6)
                ->where("f_fin",">=", now())
                ->where('id_convocatoria',$request->convocatorias)
                ->get(['inv_protocolos.*']);
        }

        if(empty($request->convocatorias)) {
            $protocolosAceptadosconCambios = InvProtocolo::where('inv_protocolos.estado', 7)
                ->where("f_fin",">=", now())
                ->get(['inv_protocolos.*']);
        }
        else
        {
            $protocolosAceptadosconCambios = InvProtocolo::where('inv_protocolos.estado', 7)
                ->where("f_fin",">=", now())
                ->where('id_convocatoria',$request->convocatorias)
                ->get(['inv_protocolos.*']);
        }

        if(empty($request->convocatorias)) {
            $protocolosExtension = InvProtocolo::where('inv_protocolos.estado', 15)
                ->get(['inv_protocolos.*']);
        }
        else
        {
            $protocolosExtension = InvProtocolo::where('inv_protocolos.estado', 15)
                ->where("f_fin",">=", now())
                ->where('id_convocatoria',$request->convocatorias)
                ->get(['inv_protocolos.*']);
        }

        //dd($protocolosAceptados);

        $instituciones=InvProyectoVinculacion::whereNotNull("convenio")->get();

        $convocatorias = InvConvocatoria::all();
        //dd($convocatorias->all());

        return view("investigacion.resumen.index",
            [   'protocolos' => $protocolos,
                'instituciones'=>$instituciones,
                'protocolosAceptados'=>$protocolosAceptados,
                'protocolosRechazados'=>$protocolosRechazados,
                'protocolosAceptadosconCambios'=>$protocolosAceptadosconCambios,
                'convocatorias'=>$convocatorias,
                'protocolosExtension'=>$protocolosExtension,]);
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
        //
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
    public function update(Request $request, InvProtocolo $resumen_protocolo)
    {
        $resumen_protocolo->update(["estado"=>8]);
        //dd($resumen_protocolo);

        Toastr::success('Protocolo devuelto','Exito');
        return redirect()->back();
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function evaluarProtocolo(Request $request, $id)
    {
        //dd($request->acuerdo);
        $request->validate([
            'acuerdo' => 'required',
            'dictamen' => 'required',
        ]);

        $protocolo = InvProtocolo::find($id);
        //dd($protocolo->all());
        //dd($actividades = InvActividad::where('id_protocolo', $id)->get());
        //fecha inicio actividad > fecha fin de protocolo

        /*dd($productos = InvProtprod::where('id_protocolo', $id)
            ->where('fecha','>', $protocolo->f_fin)
            ->get());

        dd($actividades = InvActividad::where('id_protocolo', $id)
        ->where('f_inicial', '>', $protocolo->f_fin)
        ->get());
        */

        if($request->dictamen == 5)
        {
            //$protocolo::create(["estado"=> 5]);
            $protocolo->update(["f_fin"=>$protocolo->fecha_ampliacion,
                "acuerdo"=> $request->acuerdo,
                "estado"=> 5]);
        }
        else if($request->dictamen == 6)
        {
            $protocolo->update(["acuerdo"=>$request->acuerdo,
                "estado"=> 5]);
            $productos = InvProtprod::where('id_protocolo', $id)
                ->where('fecha','>', $protocolo->f_fin)
                ->delete();
            $actividades = InvActividad::where('id_protocolo', $id)
                ->where('f_inicial', '>', $protocolo->f_fin)
                ->delete();
        }

        return redirect()->back()->with(["tipo_protocolo" => $protocolo->estado]);
        //return redirect()->back();
    }

}
