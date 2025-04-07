<?php

namespace App\Http\Controllers\Investigacion;

use App\Http\Controllers\PDF\PDF;
use App\Models\investigacion\InvActividad;
use App\Models\investigacion\InvAsignaeva;
use App\Models\investigacion\InvAspecto;
use App\Models\investigacion\InvAspeval;
use App\Models\investigacion\InvComite;
use App\Models\investigacion\InvDocumento;
use App\Models\investigacion\InvProtocolo;
use App\Models\investigacion\InvProtprod;
use App\Models\investigacion\InvResultado;
use App\Models\investigacion\InvValor;
use App\Models\investigacion\InvEvaluacion;
use Codedge\Fpdf\Fpdf\Fpdf;
use http\Env\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\investigacion\InvInvestigador;
use App\Models\general\GnralCarrera;
use App\Models\general\GnralPeriodo;
use App\Models\User;
use App\Models\general\GnralHorario;
use App\Models\general\GnralPersonal;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Validator;

class InvComiteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        // Middleware para permisos relacionados con el Comité
        $this->middleware('permission:Investigacion Ver Comite|Investigacion Crear Comite|Investigacion Editar Comite|Investigacion Borrar Comite', ['only' => ['index']]);
        $this->middleware('permission:Investigacion Crear Comite', ['only' => ['create', 'store']]);
        $this->middleware('permission:Investigacion Editar Comite', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Investigacion Borrar Comite', ['only' => ['destroy']]);

        // Middleware para permisos relacionados con la Evaluación
        /*$this->middleware('permission:Investigacion Ver Evaluacion Protocolo|Investigacion Crear Evaluacion Protocolo|Investigacion Editar Evaluacion Protocolo|Investigacion Borrar Evaluacion Protocolo', ['only' => ['evaluacionProtocolo']]);
        $this->middleware('permission:Investigacion Crear Evaluacion Protocolo', ['only' => ['evaluacionProtocolo']]);
        $this->middleware('permission:Investigacion Editar Evaluacion Protocolo', ['only' => ['evaluacionProtocolo']]);
        $this->middleware('permission:Investigacion Borrar Evaluacion Protocolo', ['only' => ['evaluacionProtocolo']]);*/
    }

    public function index()
    {

        $comite_investigacion = InvComite::where('vigencia_fin','>=', now())->get();

        $investigadores = User::join('gnral_personales','users.id','gnral_personales.tipo_usuario')
            ->join("inv_investigadores","inv_investigadores.id_usuario",'users.id')
            ->where('users.tipo_usuario',2)
            ->select('inv_investigadores.id_investigador as value',"gnral_personales.nombre as label")
            ->get();

        //Usuarios docentes

        $periodos = GnralPeriodo::where('fecha_inicio', '<>', date("Y-m-d"))->where('fecha_termino', '>=', date("Y-m-d"))->get();

        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
        ];
        return view('investigacion.comite.index',
                    ['breadcrumbs' => $breadcrumbs,
                    'periodos' => $periodos,
                    'comite_investigacion' => $comite_investigacion,
                    'investigadores' => $investigadores]);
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

        //dd($request->all());
        request()->validate(InvComite::$rules);

        $comite = InvComite::whereBetween('vigencia_inicio', [$request->vigencia_inicio, $request->vigencia_fin])->orWhereBetween('vigencia_fin',[$request->vigencia_inicio, $request->vigencia_fin])->get();
        //dd($in->user->informacionPersonal->horarioActual()->periodoCarrera->carrera->nombre);
        $ifExist = false;

        $inv = InvInvestigador::find($request->id_investigador);


       // dd($inv->user->informacionPersonal->horarioActual()->carrera);




        foreach($comite as $dato){

            if($dato->investigador->user->informacionPersonal->horarioActual())
            if($inv->user->informacionPersonal->horarioActual()->carrera == $dato->investigador->user->informacionPersonal->horarioActual()->carrera){
                $ifExist = true;
                break;
            }
        }
        if($ifExist)
        {

            Toastr::warning('El registro no puede ser completado,ya que solo puede haber un miembro de comite por carrera en el periodo de vigencia');
        }
        else
        {

            InvComite::firstOrCreate([
                "vigencia_inicio"=>$request->vigencia_inicio,
                "vigencia_fin"=>$request->vigencia_fin,
                "id_investigador"=>$request->id_investigador,
            ]);
            Toastr::success('Registro guardado correctamente','Exito');
        }


        //InvAspeval::Create($request->all());
        //InvEvaluacion::Create($request->all());
        //$investigador->Create();
        //$investigador->save()doesntHave('asignacionEvaluacion');


        return redirect()->route('investigacion-jd-comite.index');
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
    public function update(Request $request,InvComite $investigacion_jd_comite)
    {
        request()->validate(InvComite::$rules);

        $datoComite = request()->except(['_token','_method', 'id_investigador']);

        $investigacion_jd_comite->update($datoComite);

        Toastr::success('Registro editado correctamente','Exito');

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvComite $investigacion_jd_comite)
    {
        if($investigacion_jd_comite->asignacionEvaluacion->count() == 0)
        {
            //dd($investigacion_jd_comite);
            //dd($investigacion_jd_comite->asignacionEvaluacion->count());
            $investigacion_jd_comite->delete();
            Toastr::success('Registro eliminado correctamente','Exito');
        }
        else {
            Toastr::warning('El registro no puede ser eliminado, ya que se encuentran registros relacionados.');
        }
        return redirect('investigacion-jd-comite');

    }

    public function evaluacionProtocolo(){
        $comite_investigacion = InvComite::where('vigencia_fin','>=', now())->get();
        $protocolos= InvProtocolo::join("inv_evaluaciones","inv_evaluaciones.id_protocolo","inv_protocolos.id_protocolo")
            ->join("inv_comite","inv_comite.id_comite","inv_evaluaciones.id_comite")
            ->join("inv_investigadores","inv_investigadores.id_investigador","inv_comite.id_investigador")
            ->join("users","inv_investigadores.id_usuario","users.id")
            ->where("users.id",auth()->user()->id)
            ->where("inv_protocolos.estado",3)
            //->select("inv_evaluaciones.id_evaluacion")
            //->pluck("inv_evaluaciones.id_evaluacion");
            ->select("inv_protocolos.*")
            ->get();// condicion para mostrar protocolos
        $investigadores = InvComite::where('vigencia_fin','>=', now())->get();

        /*$ultimosDatos = InvProtocolo::whereHas('asignacionEvaluacion', function ($query) {
            $query->whereHas('evaluacion', function ($query) {
                $query->whereIn('id_resultado', [1, 2, 3, 4, 5]);
            });
        })->orderBy('created_at', 'desc')->take(10)->get();*/

      //  dd($protocolos);

        $protocolosEvaluados = InvProtocolo::join("inv_evaluaciones","inv_evaluaciones.id_protocolo","inv_protocolos.id_protocolo")
            ->join("inv_comite","inv_comite.id_comite","inv_evaluaciones.id_comite")
            ->join("inv_investigadores","inv_investigadores.id_investigador","inv_comite.id_investigador")
            ->join("users","inv_investigadores.id_usuario","users.id")
            ->where("users.id",auth()->user()->id)
            ->whereNotNull('inv_evaluaciones.id_resultado')
            ->where("f_fin", ">=", now())
            ->orderBy('inv_evaluaciones.fecha','desc')
            ->get(['inv_protocolos.*']);


        return view('investigacion.comite.evaluacion-protocolos',
            [   'protocolos' => $protocolos,
                'investigadores' => $investigadores,
                /*'ultimosDatos'=>$ultimosDatos,*/
                'comite_investigacion' => $comite_investigacion,
                'protocolosEvaluados' => $protocolosEvaluados
            ]);
    }

    public function estructura(Request $request, InvProtocolo $investigacion_g_protocolo){
       // dd("hola");
        $evaluacion = InvEvaluacion::all();
        $resultados = InvResultado::all();
        $invEvaluacion=count(InvProtocolo::showResultados($investigacion_g_protocolo));
       // dd($invEvaluacion);

        //dd($resultados);
        $aspeval = InvAspeval::all();
        //$documento = InvDocumento::select('propietario_id');
        $aspectos = InvAspecto::all();
        $valor = InvValor::all();
        //dd($documento);
        return view('investigacion.comite.estructura',
            ['protocolo' => $investigacion_g_protocolo,
                'evaluacion' => $evaluacion,
                'resultados' => $resultados,
                'aspectos' => $aspectos,
                'aspeval'=> $aspeval,
                'valor' => $valor,
                'resEvaluacion'=>$invEvaluacion,
                //'documento' => $documento,
            ]);
    }
    public function resultadosestructura(Request $request, InvProtocolo $investigacion_g_protocolo){
        // dd("hola");
        //dd($investigacion_g_protocolo->id_protocolo);
        //protocolos->Asignaevaluaciones->evaluaciones->aspectoeval->valores
        $evaluacione = InvEvaluacion::firstOrCreate([
            'id_asignaeva' => $request->campo_oculto,
            'id_resultado' => 8,
            'comentario' => "",
            'fecha' => now()]);

        Toastr::success('Protocolo enviado correctamente', 'Exito');
        return redirect()->route('investigacion-g-protocolo.index');
    }
    public function protocoloReactivado(Request $request, InvProtocolo $investigacion_g_protocolo){
        // dd("hola");
        //dd($investigacion_g_protocolo->id_protocolo);
        //protocolos->Asignaevaluaciones->evaluaciones->aspectoeval->valores
        $evaluacione = InvEvaluacion::firstOrCreate([
            'id_asignaeva' => $request->campo_oculto,
            'id_resultado' => 9,
            'comentario' => "El Protocolo a Sido Reactivado Para Su Edicion",
            'fecha' => now()]);

        Toastr::success('Protocolo enviado correctamente', 'Exito');
        return redirect()->route('investigacion-g-protocolo.index');
    }

    public function convocatoriaTerminada(Request $request, InvProtocolo $investigacion_g_protocolo){
        // dd("hola");
        //dd($investigacion_g_protocolo->id_protocolo);
        //protocolos->Asignaevaluaciones->evaluaciones->aspectoeval->valores
        $evaluacione = InvEvaluacion::firstOrCreate([
            'id_asignaeva' => $request->campo_oculto,
            'id_resultado' => 3,
            'comentario' => "El protocolo se Rechazo por termino de convocatoria",
            'fecha' => now()]);
        Toastr::warning('La convocatoria termino el protocolo fue rechazado', 'Advertencia');
    }
    public function resultadostabla(Request $request, InvProtocolo $investigacion_g_protocolo){
        // dd("hola");
        //dd($investigacion_g_protocolo->id_protocolo);
        //protocolos->Asignaevaluaciones->evaluaciones->aspectoeval->valores
        $evaluacion = InvEvaluacion::all();
        $resultados = InvResultado::all();
        $aspeval = InvAspeval::all();
        //$documento = InvDocumento::select('propietario_id');
        $aspectos = InvAspecto::all();
        $valor = InvValor::all();
        //dd($documento);
        $show_resultados=InvProtocolo::showResultados();
        $show_resultados_e=InvProtocolo::showResultadoEvaluacion();

        return view('investigacion.comite.resultados-estructura',
            ['protocolo' => $investigacion_g_protocolo,
                'evaluacion' => $evaluacion,
                'resultados' => $resultados,
                'aspectos' => $aspectos,
                'aspeval'=> $aspeval,
                'valor' => $valor,
                'show_resultados'=>$show_resultados,
                'show_resultados_e'=>$show_resultados_e,
                //'documento' => $documento,
            ]);
    }


    public function evaluador(Request $request, InvProtocolo $investigacion_g_protocolo){
       // dd($request->all());

        $data = $request->validate([
            "aspecto"          => "bail|required|array|min:16",
            "comentario"       => "bail|required|max:255",
            "comentarios"      => "bail|required|max:255",
            "resultado_final"  => "required",
        ], [
            "aspecto.required" => "Debes completar todos los aspectos.",
            "aspecto.min"      => "Debe haber al menos 16 aspectos.",
            "comentario.required" => "El comentario es obligatorio.",
            "comentario.max"      => "El comentario no puede superar los 255 caracteres.",
            "comentarios.required" => "El comentario final es obligatorio.",
            "comentarios.max"      => "El comentario final no puede superar los 255 caracteres.",
            "resultado_final.required" => "El resultado de la evaluación es obligatorio."
        ], [
            "aspecto"         => "Aspectos",
            "comentario"      => "Comentario",
            "comentarios"     => "Comentario final",
            "resultado_final" => "Resultado de la evaluación",
        ]);




        $id_evaluacion=InvEvaluacion::find($request->campo_oculto);//campo oculto => id_evaliacion

        //dd($id_evaluacion);
        //dd($request->all());
        //Evaluacion Final
        $id_evaluacion->update([
            //'id_asignaeva' => $request->campo_oculto,
            'id_resultado' => $request->resultado_final,
            'comentario' => $request->comentarios,
            'fecha' => now()
        ]);
        $investigacion_g_protocolo->update([
            "estado"=>$request->resultado_final
        ]);
        foreach($request->aspecto as $key => $valore){
         //Aspectos a Evaluar del protocolo
        $Aspeval = InvAspeval::firstOrCreate([
            'id_aspecto' => $key,
            'id_valor' => $valore,
            'comentario' => $request->comentario[$key],
            'id_evaluacion' => $id_evaluacion->id_evaluacion,
            ]);
        }
        return redirect()->route('investigacion-r-evaluacionprot.evaluacionProtocolo');
        //return view('investigacion.comite.evaluacion-protocolos');

    }
    public function cronograma(InvProtocolo $investigacion_g_protocolo)
    {
        $pdf=new InvActividadController();
        $pdf->pdf($investigacion_g_protocolo);

    }


}

