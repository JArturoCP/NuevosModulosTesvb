<?php
namespace App\Http\Controllers\Investigacion;

use App\Models\investigacion\InvEstudiante;
use App\Models\investigacion\InvEvaluacion;
use App\Models\investigacion\InvInforme;
use App\Models\investigacion\InvPeriodoEnvioInf;
use App\Models\investigacion\InvProyectoVinculacion;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Models\investigacion\InvProtocolo;
use App\Models\investigacion\InvLinea;
use App\Models\investigacion\InvActividad;
use App\Models\User;
use App\Models\investigacion\InvAsignaeva;
use App\Models\investigacion\InvConvocatoria;
use App\Models\investigacion\InvInvestigador;
use App\Models\investigacion\InvRol;
use App\Models\investigacion\InvProductose;
use App\Models\investigacion\InvResultado;
use App\Models\general\GnralPeriodo;
use App\Models\investigacion\InvColaborador;
use App\Models\investigacion\InvInvestigadorexterno;
use App\Models\investigacion\InvProtprod;
use App\Models\investigacion\InvInstitucion;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use DateTime;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class InvProtocoloController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
    /*
        $this->middleware('permission:Ver-Investigacion-Protocolo|crear-Investigacion-Protocolo|Editar-Investigacion-Protocolo|Borrar-Investigacion-Protocolo|Ver-Informe',['only' => ['index']]);
        $this->middleware('permission:Crear-Investigacion-Protocolo', ['only' => ['create','store']]);
        $this->middleware('permission:Editar-Investigacion-Protocolo', ['only' => ['edit','update']]);
        $this->middleware('permission:Borrar-Investigacion-Protocolo', ['only' => ['destroy']]);
        //$this->middleware('permission:Ver-Informe', ['only' => ['index']]);
        */
        $this->middleware('permission:Investigacion Ver Protocolo|Investigacion Crear Protocolo|Investigacion Editar Protocolo|Investigacion Borrar Protocolo|Investigacion Ver Informe', ['only' => ['index']]);

        $this->middleware('permission:Investigacion Crear Protocolo', ['only' => ['create', 'store']]);

        $this->middleware('permission:Investigacion Editar Protocolo', ['only' => ['edit', 'update']]);

        $this->middleware('permission:Investigacion Borrar Protocolo', ['only' => ['destroy']]);
    }



    public function index(Request $request)
    {

        $datosLineas = InvLinea::join("gnral_carreras",'gnral_carreras.id_carrera','inv_lineas.id_carrera')
            ->orderBy('inv_lineas.id_carrera','asc')->get();

        $SinAsignar= InvProtocolo::whereNotIn("id_protocolo",InvAsignaeva::all()->pluck("propietario_id"));
        //$protocolos = InvProtocolo::all();

        $proyectoVigente= InvProtocolo::join("inv_investigadores","inv_investigadores.id_investigador","inv_protocolos.id_investigador")
                        ->join("users","inv_investigadores.id_usuario","users.id")
                        ->where("users.id",auth()->user()->id)
                        ->where("estado",5)
                        ->where("f_fin", ">", now())
                        ->select("inv_protocolos.*")
                        ->get();

        $proyectoCaputura= InvProtocolo::join("inv_investigadores","inv_investigadores.id_investigador","inv_protocolos.id_investigador")
            ->join("users","inv_investigadores.id_usuario","users.id")
            ->where("users.id",auth()->user()->id)
            ->where("f_fin", ">", now())
            ->where("estado",1)
            //->orWhere("estado",8)
            ->select("inv_protocolos.*")
            ->get();

        $proyectoCaputuraCount= InvProtocolo::join("inv_investigadores","inv_investigadores.id_investigador","inv_protocolos.id_investigador")
            ->join("users","inv_investigadores.id_usuario","users.id")
            ->where("users.id",auth()->user()->id)
            ->where("estado",1)
            ->where("f_fin", ">", now())
            ->orWhere("estado",8)
            ->select("inv_protocolos.*")
            ->count();
        //dd($proyectoCaputuraCount);

        $proyectoEnviado= InvProtocolo::join("inv_investigadores","inv_investigadores.id_investigador","inv_protocolos.id_investigador")
            ->join("users","inv_investigadores.id_usuario","users.id")
            ->where("users.id",auth()->user()->id,)
            ->where("estado","=",2)
            ->where("f_fin", ">", now())
            ->select("inv_protocolos.*")
            ->get();

        $proyectoAceptado= InvProtocolo::join("inv_investigadores","inv_investigadores.id_investigador","inv_protocolos.id_investigador")
            ->join("users","inv_investigadores.id_usuario","users.id")
            ->where("users.id",auth()->user()->id,)
            ->where("estado","=",5)
            ->where("f_fin", ">", now())
            ->select("inv_protocolos.*")
            ->get();

        $proyectoRechazado= InvProtocolo::join("inv_investigadores","inv_investigadores.id_investigador","inv_protocolos.id_investigador")
            ->join("users","inv_investigadores.id_usuario","users.id")
            ->where("users.id",auth()->user()->id,)
            ->where("estado","=",6)
            ->where("f_fin", ">", now())
            ->select("inv_protocolos.*")
            ->get();

        ///value 8 actual 7
        $proyectoAceptadoconCambios= InvProtocolo::join("inv_investigadores","inv_investigadores.id_investigador","inv_protocolos.id_investigador")
            ->join("users","inv_investigadores.id_usuario","users.id")
            ->where("users.id",auth()->user()->id,)
            ->where('estado', '=', 8)
            ->where("f_fin", ">", now())
            //->orWhere('estado', '=', 7)
            ->select("inv_protocolos.*")
            ->get();

        $proyectoExtensionVigencia= InvProtocolo::join("inv_investigadores","inv_investigadores.id_investigador","inv_protocolos.id_investigador")
            ->join("users","inv_investigadores.id_usuario","users.id")
            ->where("users.id",auth()->user()->id,)
            ->where("estado","=",14)
            ->where("f_fin", ">", now())
            ->select("inv_protocolos.*")
            ->get();

        $proyectofinalizado= InvProtocolo::join("inv_investigadores","inv_investigadores.id_investigador","inv_protocolos.id_investigador")
            ->join("users","inv_investigadores.id_usuario","users.id")
            ->where("users.id",auth()->user()->id,)
            ->where("f_fin","<=",now())
            ->select("inv_protocolos.*")
            ->get();
        //dd($proyectofinalizado);


        $accepteds = InvResultado::join('inv_evaluaciones', 'inv_resultados.id_resultado', '=', 'inv_evaluaciones.id_resultado')
            ->join('inv_asignaeva', 'inv_evaluaciones.id_asignaeva', '=', 'inv_asignaeva.id_asignaeva')
            ->join('inv_protocolos', 'inv_asignaeva.propietario_id', '=', 'inv_protocolos.id_protocolo')
            ->join('inv_convocatorias', [
                ['inv_protocolos.f_inicio', '>=', 'inv_convocatorias.fecha_inicio'],
                ['inv_protocolos.f_fin', '<=', 'inv_convocatorias.fecha_fin']
            ])
            ->where('inv_resultados.id_resultado', 1)
            ->whereNull('inv_protocolos.deleted_at')
            ->select('inv_protocolos.*')
            ->distinct()
            ->get();
    /*$accepteds=collect([]);*/

        $combinedResults = $accepteds;
        /*dd($combinedResults);*/

        $productos_esperados = InvProductose::where("estado","<>",0)->get();


        $now = Carbon::now();

        $usuarios_alumnos = User::join('gnral_alumnos', 'users.id', '=', 'gnral_alumnos.id_usuario')
            ->where('tipo_usuario', 1)
            ->whereDate('users.created_at', '>=', $now->copy()->subYears(7))
            ->whereDate('users.created_at', '<', $now)
            ->whereNotNull("gnral_alumnos.nombre")
            ->whereNotNull("gnral_alumnos.apaterno")
            ->whereNotNull("gnral_alumnos.amaterno")
            ->selectRaw("users.id as value, CONCAT(gnral_alumnos.nombre, ' ', gnral_alumnos.apaterno, ' ', gnral_alumnos.amaterno) as label")
            ->get();
        //dd($usuarios_alumnos);

    //dd($usuarios_alumnos->toJson());


        // dd($usuarios_alumnos);
        $usuarios_docentes = User::join('gnral_personales','users.id','gnral_personales.tipo_usuario')
            ->where('users.tipo_usuario',2)
            ->whereNotNull("gnral_personales.nombre")
            ->select('users.id as value',"gnral_personales.nombre as label")
            ->get(); //Usuarios docentes
       // dd($usuarios_docentes);

        $convocatoria = InvConvocatoria::where('fecha_inicio', '<=', date("Y-m-d"))->where('fecha_fin', '>=', date("Y-m-d"))->first(); //Busca la convocatoria en curso
        $productos_evidencia = InvProductose::join('inv_evidencias','inv_productose.id_productose',"inv_evidencias.id_evidencia")->where("inv_productose.descripcion_pe")->select('descripcion_ev')->get();;


        /*
       dd($productos_evidencia);
        if ($productos_evidencia == null){//Si no se encuentra convocatoria disponible no es posible registrar un protocolo
            Toastr::warning('El protocolo no puede ser registrado, ya que no encuentra una convocatoria abierta.');
        }*/
        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
        ];
        //Calcular el periodo del protocolo
        $datesStart = collect();
        $datesEnd = collect();
        $dateNow = Carbon::now();
        $dateEnd = Carbon::now()->addYears(3)->addMonth(3);
        $period = CarbonPeriod::create($dateNow , $dateEnd);
        //dd($period);
        foreach ($period as $date)
        {
            $first = $date->copy()->firstOfMonth();
            //$first = $first->copy()->next(Carbon::MONDAY);
            if(($first->format("d-m-Y")==$date->format("d-m-Y"))&&($date->month==8||$date->month==1))
                $datesStart->push( $date->format('d-m-Y'));
            $last = $date->copy()->endOfMonth();
            //$last = $last->copy()->previous(Carbon::FRIDAY);
            if(($last->format("d-m-Y")==$date->format("d-m-Y"))&&($date->month==7||$date->month==12)&&!$datesStart->isEmpty())
                $datesEnd->push( $date->format("d-m-Y"));
        }


        $instituciones=InvProyectoVinculacion::whereNotNull("convenio")->get();
      //  dd($instituciones);


        //$usuarios_alumnos=$usuarios_alumnos->toJson();

       // dd($usuarios_alumnos);

        $convocatorias = InvConvocatoria::where('fecha_inicio', '<=', date("Y-m-d"))->where('fecha_fin', '>=', date("Y-m-d"))->get();

        //Consulta para validar que haya por lo menos una fecha abierta para el envío de informes
        $inv_periodo_envio_inf = InvPeriodoEnvioInf::where('fecha_inicio','<=', date("Y-m-d"))->where('fecha_fin', '>=', date("Y-m-d"))->first();

        //Verifica si existe algun informe realizado de un protocolo, tambien verifica que dicho informe tenga un periodo asignado
        //En caso de haberlo regresa la variable protocolo con un campo adicional que es la llave para poder validar la condicion de la vista
        $proyectoAceptado->map(function($proyecto) use($inv_periodo_envio_inf) {

                    $informe_key = InvInforme::where('id_protocolo',$proyecto->id_protocolo)
                        ->where('id_periodo_envio_inf',$inv_periodo_envio_inf->id_periodo_envio_inf??0)
                        ->count();
                    return $proyecto['informe_ok'] = $informe_key;
        });
        $inv_convocatoria = InvConvocatoria::where('fecha_inicio','<=', now())
            ->where('fecha_fin','>=',now())
            ->whereIn('id_estado', [2, 3])
            ->first();
        $statusConvocatoria = $inv_convocatoria?true:false;
        //dd($statusConvocatoria, $inv_convocatoria);

        return view('investigacion.protocolos.index',
            [   'breadcrumbs' => $breadcrumbs,
                'proyectoCapura' => $proyectoCaputura,
                'proyectoVigente'=>$proyectoVigente,
                'combinedResults'=>$combinedResults,
                'datosLineas'=>$datosLineas,
                'usuarios_alumnos' => $usuarios_alumnos,
                'usuarios_docentes' => $usuarios_docentes,
                'SinAsignar' => $SinAsignar,
                'proyectoEnviado'=>$proyectoEnviado,
                'proyectoAceptado'=>$proyectoAceptado,
                'proyectoRechazado'=>$proyectoRechazado,
                'proyectoAceptadoconCambios'=>$proyectoAceptadoconCambios,
                'productos_esperados' => $productos_esperados,
                'instituciones'=>$instituciones,
                'convocatorias' => $convocatorias,
                'proyectoCaputuraCount' =>$proyectoCaputuraCount,
                'proyectoExtensionVigencia' =>$proyectoExtensionVigencia,
                'proyectofinalizado'=>$proyectofinalizado,
                'statusConvocatoria'=>$statusConvocatoria,
            ],compact("datesEnd","datesStart",'convocatoria','inv_periodo_envio_inf'));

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

        //$convocatoria = InvConvocatoria::where('fecha_inicio', '<=', date("Y-m-d"))->where('fecha_fin', '>=', date("Y-m-d"))->first();
        $convocatorias = InvConvocatoria::where('fecha_inicio', '<=', date("Y-m-d"))->where('fecha_fin', '>=', date("Y-m-d"))->get();


        // Validar que la convocatoria seleccionada por el usuario está en la lista de convocatorias activas
        $convocatoriaId = $request->input('convocatoria');
        $convocatoria = $convocatorias->find($convocatoriaId);

        if ($convocatoria == null) {
            Toastr::warning('El protocolo no puede ser registrado, ya que no encuentra una convocatoria abierta.');
        } else {
            $periodo_en_curso = GnralPeriodo::where('fecha_inicio', '<=', date("Y-m-d"))->where('fecha_termino', '>=', date("Y-m-d"))->first();
            $investigador = Auth::user()->investigador($periodo_en_curso->id_periodo)->first();

            $f_inicio = $request->input('f_inicio');

            $mes_anio = date('m-Y', strtotime($f_inicio));

            $ultimo_consecutivo = InvProtocolo::where('clave_registro', 'LIKE', "INVES-{$mes_anio}-%")
                ->max('clave_registro');

            $consecutivo = intval(substr($ultimo_consecutivo, -3)) + 1;

            $clave_registro = "INVES-{$mes_anio}-" . str_pad($consecutivo, 3, '0', STR_PAD_LEFT);

            $request->merge([
                'id_convocatoria' => $convocatoria->id_convocatoria,
                'id_investigador' => $investigador->id_investigador,
                'estado' => 1,
                'clave_registro' => $clave_registro
            ]);

            $datosProtocolos = $request->except(['_token', 'mode']);

            $nuevo_protocolo = InvProtocolo::create($datosProtocolos);

            Toastr::success('El Protocolo se ha registrado correctamente', 'Exito');
        }

        return redirect()->route('investigacion-g-protocolo.index');
    }


    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InvProtocolo  $InvProtocolo
     * @return \Illuminate\Http\Response
     */
    public function show(InvProtocolo $protocolo)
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
        $convocatoria = InvConvocatoria::where('fecha_inicio', '<=', date("Y-m-d"))->where('fecha_fin', '>=', date("Y-m-d"))->first(); //Busca la convocatoria en curso

        if($convocatoria = null)
        {
            Toastr::warning('El protocolo no puede ser modificado, ya que no se encuentra dentro del periodo');
        }
        else {
            request()->validate(InvProtocolo::$rules);
            $datosProtocolo = request()->except(['_token','_method','id_protocolo']);
            $investigacion_g_protocolo->update($datosProtocolo);

            Toastr::success('Protocolo editado correctamente', 'Exito');
        }
        return redirect()->back()->with(["tipo_protocolo" => $investigacion_g_protocolo->estado]);
        //return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvProtocolo  $InvProtocolo
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvProtocolo $investigacion_g_protocolo)
    {

        $convocatoria = InvConvocatoria::where('fecha_inicio', '<=', date("Y-m-d"))->where('fecha_fin', '>=', date("Y-m-d"))->first(); //Busca la convocatoria en curso

        /*if($investigacion_g_protocolo->asignacionEvaluacion == null || $investigacion_g_protocolo->asignacionEvaluacion->evaluacion == null && $convocatoria = null)
        {
            $investigacion_g_protocolo->delete();
            Toastr::success('Protocolo eliminado correctamente','Exito');
        }
        else {
            Toastr::warning('El protocolo no puede ser eliminado, ya que se encuentra en proceso de validación.');
        }*/
        if($convocatoria = null)
        {
            Toastr::warning('El protocolo no puede ser eliminado, ya que ya se ha cerrado la convocatoria');

        }
        else {
            $investigacion_g_protocolo->delete();
            Toastr::success('Protocolo eliminado correctamente','Exito');
        }
        return redirect('investigacion-g-protocolo');

    }

    public function investigadores(Request $request, InvProtocolo $investigacion_g_protocolo)
    {
        //dd($investigacion_g_protocolo->all());
        $validator = Validator::make($request->all(), InvColaborador::$rules);

        if ($validator->fails()) {
            //return view('investigacion.protocolos.investigadores',
            // ['investigador_lista' => $investigador_list]);
            return redirect()->back()->with(["open_modal_investigadores"=>$investigacion_g_protocolo->id_protocolo,"tipo_protocolo" => $investigacion_g_protocolo->estado,"error_user_register"=>true]);
            //return redirect('investigacion-g-protocolo')->with(["open_modal_investigadores"=>$investigacion_g_protocolo->id_protocolo,"error_user_register"=>true]);
        }

        $periodo = GnralPeriodo::where('fecha_inicio', '<=', date("Y-m-d"))->where('fecha_termino', '>=', date("Y-m-d"))->first();

        //$investigador = User::find($request->id_investigador)->investigador($request->id_rol, $periodo->id_periodo);
        $datosInvestigador = ['id_protocolo' => $investigacion_g_protocolo->id_protocolo,
                            'id_investigador' => $request->id_investigador,
                            ];
        //dd($investigacion_g_protocolo);
        InvColaborador::firstOrCreate($datosInvestigador);

        Toastr::success('Investigador registrado correctamente','Exito');

        return redirect()->back()->with(["open_modal_investigadores"=>$investigacion_g_protocolo->id_protocolo,"tipo_protocolo" => $investigacion_g_protocolo->estado]);
        //return redirect()->back()->with(["open_modal_investigadores"=>$investigacion_g_protocolo->id_protocolo]);
        //return redirect('investigacion-g-protocolo')->with(["open_modal_investigadores"=>$investigacion_g_protocolo->id_protocolo]);
    }
    public function investigadorestudiante(Request $request, InvProtocolo $investigacion_g_protocolo)
    {
        //dd($request->all());

        $validator = Validator::make($request->all(), InvEstudiante::$rules);
        if ($validator->fails()) {
            //return view('investigacion.protocolos.investigadores',
            // ['investigador_lista' => $investigador_list]);
            return redirect()->back()->with(["open_modal_investigadores"=>$investigacion_g_protocolo->id_protocolo,"tipo_protocolo" => $investigacion_g_protocolo->estado,"error_user_register"=>true]);
            //return redirect('investigacion-g-protocolo')->with(["open_modal_investigadores"=>$investigacion_g_protocolo->id_protocolo,"error_user_register"=>true]);
        }


        $periodo = GnralPeriodo::where('fecha_inicio', '<=', date("Y-m-d"))->where('fecha_termino', '>=', date("Y-m-d"))->first();

        //$dataUser=User::where("name","PALMA CARBAJAL ABNER EMIGDIO")->get();

        //dd($dataUser);
        //$idUser=$dataUser->id;
        //dd(User::find($request->id_investigador));
        //$investigador = User::find($request->id_usuario)->estudiante( $periodo->id_periodo);
        //$investigador_list = $investigacion_g_protocolo->investigadores()->get();
        $datosInvestigador = ['id_protocolo' => $investigacion_g_protocolo->id_protocolo,
            'id_usuario' => $request->id_usuario,
        ];



        InvEstudiante::firstOrCreate($datosInvestigador);

        //$estudiante = InvEstudiante::firstOrCreate($datosInvestigador);


        Toastr::success('Investigador registrado correctamente','Exito');
        //return view('investigacion.protocolos.investigadores',
        // ['investigador_lista' => $investigador_list]);

        return redirect()->back()->with(["open_modal_investigadores"=>$investigacion_g_protocolo->id_protocolo,"tipo_protocolo" => $investigacion_g_protocolo->estado]);
        //return redirect('investigacion-g-protocolo')->with(["open_modal_investigadores"=>$investigacion_g_protocolo->id_protocolo]);

    }
    public function investigadorDestroy(Request $request,InvProtocolo $investigacion_g_protocolo)
    {
        //dd($request->all());
        //dd($investigacion_g_protocolo->id_protocolo);
        $investigador_protocolo = InvColaborador::where('id_protocolo', $investigacion_g_protocolo->id_protocolo)
                                                    ->where('id_investigador',$request->id_investigador)->first();
        //dd($investigador_protocolo);
        $investigador_protocolo->delete();
        Toastr::success('investigador eliminado correctamente','Exito');

        return redirect()->back()->with(["open_modal_investigadores"=>$investigacion_g_protocolo->id_protocolo,"tipo_protocolo" => $investigacion_g_protocolo->estado]);
        //return redirect()->back();
        //return redirect('investigacion-g-protocolo');
    }
    public function investigadorestudianteDestroy(Request $request,InvEstudiante $id_inv_estu)
    {
        //dd($id_inv_estu);
        $protocolo = InvProtocolo::where('id_protocolo',$id_inv_estu->id_protocolo)
            ->select('inv_protocolos.*')
            ->first();
        //dd($protocolo->all());

        $id_inv_estu->delete();
        Toastr::success('investigador eliminado correctamente','Exito');

        return redirect()->back()->with(["open_modal_investigadores"=>$protocolo->id_protocolo,"tipo_protocolo" => $protocolo->estado]);
        //return redirect()->back();
        //return redirect('investigacion-g-protocolo');

    }


    public function buscar(Request $request)
    {
        $query = $request->get('query');

        $registros = Registro::where('nombre', 'like', '%'.$query.'%')->pluck('nombre');

        return response()->json($registros);
    }

    public function investigadorExternoDestroy(Request $request,InvProtocolo $investigacion_g_protocolo)
    {
        $investigador_externo = InvInvestigadorexterno::where('id_investigadorexterno', $request->id_investigadorexterno)->first();
        $investigador_externo->delete();
        Toastr::success('investigador eliminado correctamente','Exito');

        return redirect('investigacion-g-protocolo');

    }

    public function sendProtocolo(InvProtocolo $protocolo)
    {
        //$estado = $protocolo->estado==8?3:($protocolo->estado==14?15:2);
        if($protocolo->estado==14){
            $protocolo->update(["estado"=>$protocolo->estado=15]);
        }
        else
        {
            $protocolo->update(["estado"=>$protocolo->estado==8?3:2]);
        }
        Toastr::success('Investigador registrado correctamente','Exito');
        return redirect('investigacion-g-protocolo');

    }

    public function irASeguimientos($id)
    {
        // Aquí obtienes el protocolo u otra información según el $id proporcionado
        $protocolo = InvProtocolo::find($id);

        // Rediriges a la vista de seguimientos con la información del protocolo
        return view('investigacion.seguimientos.index', ['protocolo' => $protocolo]);
    }

    public function solicitarAmpliacion(Request $request,$id)
    {
        //dd($id,$request->all());
        $protocolo = InvProtocolo::where('id_protocolo',$id)
            ->select('inv_protocolos.*')
            ->first();
        //dd($protocolo->all());

        try {
            $request->validate([
                'motivo' => 'required',
                'fecha' => 'required|date',
            ]);
        } catch (ValidationException $e) {
            return redirect()->back()->with(["open_modal_evaluar"=>$protocolo->id_protocolo,"tipo_protocolo" => $protocolo->estado]);
        }

        $fecha = Carbon::createFromFormat('d-m-Y', $request->fecha)->format('Y-m-d');
        InvProtocolo::where('id_protocolo',$id)->update([
            'solicitar_ampliacion' => $request->motivo,
            'fecha_ampliacion' => $fecha,
            'estado' => 14,
        ]);

        Toastr::success('Se ha solicitado una ampliación de vigencia','Exito');

        return redirect()->back()->with(["tipo_protocolo" => $protocolo->estado]);
        //return redirect()->back();
        //return redirect()->back()->with('tab', 'tabAceptado');
    }

}
