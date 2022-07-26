<?php
namespace App\Http\Controllers\investigacion;

use App\Models\investigacion\InvProtocolo;
use App\Models\investigacion\InvLinea;
use App\Models\investigacion\InvActividad;
use App\Models\investigacion\User;
use App\Models\investigacion\InvConvocatoria;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class InvProtocoloController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()   
    {      
        $datosLineas=InvLinea::all();
        $protocolos=InvProtocolo::all();
        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
            
        ];
        return view('investigacion.protocolos.index',['breadcrumbs' => $breadcrumbs, 'protocolos' => $protocolos,'datosLineas'=>$datosLineas]);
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
        request()->validate(InvProtocolo::$rules);

        $convocatoria = InvConvocatoria::where('fecha_inicio', '<=', date("Y-m-d"))->where('fecha_fin', '>=', date("Y-m-d"))->first(); //Busca la convocatoria en curso

        if($convocatoria == null)//Si no se encuentra convocatoria disponible no es posible registrar un protocolo
            Toastr::warning('El protocolo no puede ser registrado, ya que no encuentra una convocatoria abierta.');
        else{
            $request->request->add(['id_convocatoria' => $convocatoria->id_convocatoria]);
            $datosProtocolos = request()->except(['_token','mode']);

            InvProtocolo::create($datosProtocolos);
            Toastr::success('El Protocolo se ha registrada correctamente','Exito');
        }

        return redirect()->route('investigacion-g-protocolo.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InvProtocolo  $InvProtocolo
     * @return \Illuminate\Http\Response
     */
    public function show( InvProtocolo $protocolo)
    {
        $actividades=InvActividad::join("InvProtocolo","InvProtocolo.id_protocolo","inv_actividades.id_protocolo")->get();

        return view("investigacion.protocolo.show",compact("protocolo","actividades"));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InvProtocolo $inv_protocolos
     * @return \Illuminate\Http\Response
     */
    public function edit(InvProtocolo $protocolo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InvProtocolo $iInvProtocolo
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InvProtocolo $investigacion_g_protocolo)
    {

        request()->validate(InvProtocolo::$rules);

        $datosProtocolo = request()->except(['_token','_method','id_protocolo']);
        $investigacion_g_protocolo->update($datosProtocolo);

        Toastr::success('Protocolo editado correctamente', 'Exito');

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvProtocolo  $InvProtocolo
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvProtocolo $investigacion_g_protocolo)
    {
        if($investigacion_g_protocolo->asignacionEvaluacion == null || $investigacion_g_protocolo->asignacionEvaluacion->evaluacion == null)
        {
            $investigacion_g_protocolo->delete();
            Toastr::success('Protocolo eliminado correctamente','Exito');
        }
        else {
            Toastr::warning('El protocolo no puede ser eliminado, ya que se encuentran validado.');
        }
        return redirect('investigacion-g-protocolo');

    }
}
