<?php
namespace App\Http\Controllers\investigacion;

use App\Models\investigacion\InvProtocolo;
use App\Models\investigacion\InvLinea;
use App\Models\investigacion\InvActividad;
use App\Models\User;
use App\Models\investigacion\InvConvocatoria;
use App\Models\investigacion\InvInvestigador;
use App\Models\investigacion\InvRol;
use App\Models\general\GnralPeriodo;
use App\Models\investigacion\InvProtocolosinvs;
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
        $datosLineas = InvLinea::all();
        $protocolos = InvProtocolo::all();
        $roles = InvRol::whereNotIn('id_rol', [1,2,3])->get(); //Roles disponibles para asignar a un investigador
        $investigadores = InvInvestigador::whereNotIn('id_rol', [1,2,3])->whereHas('user.informacionPersonal')->get(); //Investigadores que no son de comite o investigadores
        $usuarios = User::where('tipo_usuario','2')->get(); //Usuarios docentes
        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
            
        ];
        return view('investigacion.protocolos.index',
            [   'breadcrumbs' => $breadcrumbs, 
                'protocolos' => $protocolos,
                'datosLineas'=>$datosLineas,
                'roles' => $roles,
                'usuarios' => $usuarios,
                'investigadores' => $investigadores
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
            $request->request->add(['id_convocatoria' => $convocatoria->id_convocatoria]);
            $datosProtocolos = request()->except(['_token','mode']);

            $nuevo_protocolo = InvProtocolo::create($datosProtocolos);

            /** Asignacion de protocolo a usuario **/
            $periodo_en_curso = GnralPeriodo::where('fecha_inicio', '<=', date("Y-m-d"))->where('fecha_termino', '>=', date("Y-m-d"))->first();
            $investigador = Auth::user()->rolesInvestigador()->where('id_rol', '3')->where('id_periodo', $periodo_en_curso->id_periodo)->first();

            //si el usuario no cuenta con un rol de investigador en el periodo en curso crea una instancia de investigador
            if($investigador == null){
                $investigador = new InvInvestigador;
                $investigador->id_rol = 3;
                $investigador->id_periodo = $periodo_en_curso->id_periodo;
                $investigador->id_usuario = Auth::user()->id_usuario;
                $investigador->save();
            }
            //Creacion de relacion protocolo-investigador
            $protocolo_investigador = new InvProtocolosinvs;
            $protocolo_investigador->id_investigador = $investigador->id_investigador;
            $protocolo_investigador->id_protocolo = $nuevo_protocolo->id_protocolo;
            $protocolo_investigador->save();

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
            Toastr::warning('El protocolo no puede ser eliminado, ya que se encuentran validado.');
        }
        return redirect('investigacion-g-protocolo');

    }

    public function investigadores(Request $request, InvProtocolo $investigacion_g_protocolo)
    {
        $request->request->add(['id_protocolo' => $investigacion_g_protocolo->id_protocolo]);

        request()->validate(InvProtocolosinvs::$rules);

        $datosInvestigador = request()->except(['_token','mode']);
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
}
