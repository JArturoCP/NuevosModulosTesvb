<?php

namespace App\Http\Controllers\Investigacion;

use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Models\investigacion\InvProtocolo;
use App\Models\investigacion\InvAsignaEvaInf;
use App\Models\investigacion\InvPregInforme;
use App\Models\investigacion\InvAsignaInforme;

class InvSeguimientoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    function __construct()
    {
        $this->middleware('permission:Ver-Seguimiento-Informe|Crear-Seguimiento-Informe|Editar-Seguimiento-Informe|Borrar-Seguimiento-Informe',['only' => ['index','show']]);
        $this->middleware('permission:Crear-Seguimiento-Informe', ['only' => ['create','store']]);
        $this->middleware('permission:Editar-Seguimiento-Informe', ['only' => ['edit','update']]);
        $this->middleware('permission:Borrar-Seguimiento-Informe', ['only' => ['destroy']]);
    }

    public function index()
    {

        $preguntas = InvPregInforme::all();
        return view('investigacion.seguimientos.seguimiento', ['preguntas' => $preguntas]);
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
            'valores' => 'required|array',
            'valores.*' => 'required',
            'evidencia_cronograma' => 'required|array',
            'evidencia_cronograma.*' => 'required',
            'cumplimiento' => 'required',
            'comentarios_generales' => 'required',
        ]);

        $id_asigna = $request->actualizar_informe;

        // Guardar los datos en la tabla inv_asigna_eva_inf
        foreach ($request->evidencia_cronograma as $id_pregunta => $resultado) {
            InvAsignaEvaInf::create([
                'id_asigna_informes' => $id_asigna,
                'id_pregunta' => $id_pregunta,
                'id_resultado' => $resultado,
                'valor' => $request->valores[$id_pregunta],
            ]);
        }

        // Actualizar los campos en la tabla inv_asigna_informes
        $inv_asigna_informes = InvAsignaInforme::find($id_asigna);
        $inv_asigna_informes->id_resultado = $request->cumplimiento;
        $inv_asigna_informes->comentario = $request->comentarios_generales;
        $inv_asigna_informes->save();

        Toastr::success('Su formulario ha sido contestado exitosamente', 'Éxito');
        return redirect()->route('investigacion.asignacion-evaluaciones.evaluacion');


    }


     /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function show($id)
    {
       // dd($id);
        //$protocolos = InvProtocolo::find($id);

        $asignacion = InvAsignaInforme::find($id);
        //dd($asignacion);

        $preguntas = InvPregInforme::all();




        $informes_todo=InvProtocolo::join("inv_informes","inv_informes.id_protocolo","=","inv_protocolos.id_protocolo")
            ->join("inv_asigna_informes","inv_asigna_informes.id_informe","=","inv_informes.id_informe")
            ->where("inv_asigna_informes.id_asigna_informes",$id)
            ->first();

        //dd($informes_todo);
        return view('investigacion.seguimientos.seguimiento', compact('asignacion', 'preguntas', 'informes_todo'));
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

    public function update(Request $request, $id)
    {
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
}
