<?php
namespace App\Http\Controllers\investigacion;

use App\Models\investigacion\InvProtocolo;
use App\Models\investigacion\InvLinea;
use App\Models\investigacion\InvActividad;
use App\Models\User;
use App\Models\investigacion\InvConvocatoria;
use App\Models\investigacion\InvInvestigador;
use App\Models\investigacion\InvRol;
use App\Models\investigacion\InvProductose;
use App\Models\general\GnralPeriodo;
use App\Models\investigacion\InvProtocolosinvs;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use DateTime;

class InvProtocoloController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()   
    {    
        $datosLineas = InvLinea::all();
        $protocolos = InvProtocolo::all();
        $protocolos = InvProtocolo::all();
        $productos_esperados = InvProductose::all();
        $usuarios_alumnos = User::where('tipo_usuario',1)->get(); //Usuarios alumnos
        $usuarios_docentes = User::where('tipo_usuario',2)->get(); //Usuarios docentes
    
        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
            
        ];
        return view('investigacion.protocolos.index',
            [   'breadcrumbs' => $breadcrumbs, 
                'protocolos' => $protocolos,
                'datosLineas'=>$datosLineas,
                'usuarios_alumnos' => $usuarios_alumnos,
                'usuarios_docentes' => $usuarios_docentes,
                'productos_esperados' => $productos_esperados
            ]);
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
            /** Asignacion de protocolo a usuario **/
            $periodo_en_curso = GnralPeriodo::where('fecha_inicio', '<=', date("Y-m-d"))->where('fecha_termino', '>=', date("Y-m-d"))->first();

            $investigador = Auth::user()->investigador('3', $periodo_en_curso->id_periodo);

            //Creacion de protocolo
            $request->request->add(['id_convocatoria' => $convocatoria->id_convocatoria, 
                                    'id_investigador' => $investigador->id_investigador]);
            $datosProtocolos = request()->except(['_token','mode']);

            $nuevo_protocolo = InvProtocolo::create($datosProtocolos);
            /** End asignacion de protocolo a usuario **/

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
        //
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
            Toastr::warning('El protocolo no puede ser eliminado, ya que se encuentra en proceso de validación.');
        }
        return redirect('investigacion-g-protocolo');

    }

    public function investigadores(Request $request, InvProtocolo $investigacion_g_protocolo)
    {
        request()->validate(InvProtocolosinvs::$rules);

        $periodo = GnralPeriodo::where('fecha_inicio', '<=', date("Y-m-d"))->where('fecha_termino', '>=', date("Y-m-d"))->first();
        $investigador = User::find($request->id_investigador)->investigador($request->id_rol, $periodo->id_periodo);

        $datosInvestigador = ['id_protocolo' => $investigacion_g_protocolo->id_protocolo, 
                            'id_investigador' => $investigador->id_investigador];

        InvProtocolosinvs::create($datosInvestigador);

        Toastr::success('Investigador registrado correctamente','Exito');

        return redirect('investigacion-g-protocolo');

    }

    public function investigadorDestroy(Request $request,InvProtocolo $investigacion_g_protocolo)
    {
        $investigador_protocolo = InvProtocolosinvs::where('id_protocolo',$investigacion_g_protocolo->id_protocolo)
                                                    ->where('id_investigador', $request->id_investigador)->first();
        $investigador_protocolo->delete();
        Toastr::success('investigador eliminado correctamente','Exito');

        return redirect('investigacion-g-protocolo');

    }

    public function investigadorExternoDestroy(Request $request,InvProtocolo $investigacion_g_protocolo)
    {
        $investigador_externo = InvInvestigadorexterno::where('id_investigadorexterno', $request->id_investigadorexterno)->first();
        $investigador_externo->delete();
        Toastr::success('investigador eliminado correctamente','Exito');

        return redirect('investigacion-g-protocolo');

    }

}
