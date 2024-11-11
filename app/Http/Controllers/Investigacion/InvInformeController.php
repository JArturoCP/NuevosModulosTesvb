<?php

namespace App\Http\Controllers\Investigacion;

use App\Models\investigacion\InvActividad;
use App\Models\investigacion\InvAsignaInforme;
use App\Models\investigacion\InvPeriodoEnvioInf;
use App\Models\investigacion\InvPregInforme;
use App\Models\investigacion\InvProductose;
use App\Models\investigacion\InvProtocolo;
use App\Models\investigacion\InvProtprod;
use App\Models\investigacion\InvProyectoVinculacion;
use App\Models\investigacion\InvResultado;
use App\Models\investigacion\InvSeguimientoAct;
use App\Models\investigacion\InvSeguimientoMeta;
use App\Models\User;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use App\Models\investigacion\InvInforme;
use App\Models\investigacion\InvTipo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Models\investigacion\InvComite;
use App\Models\investigacion\InvInvestigador;



class InvInformeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     * Función que retorna la vista principal
     * de infromes para Jefes de departamento
     */

    function __construct()
    {
        $this->middleware('permission:Investigacion Ver Informe|Investigacion Crear Informe|Investigacion Editar Informe|Investigacion Borrar Informe', ['only' => ['index', 'show']]);
        $this->middleware('permission:Investigacion Crear Informe', ['only' => ['create', 'store']]);
        $this->middleware('permission:Investigacion Editar Informe', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Investigacion Borrar Informe', ['only' => ['destroy']]);
    }



    public function index(Request $request)
    {
        //Vista el informe realizado
        $id= 101;
        //Periodo
        $date=Carbon::now();

        //Primero del mes habil   //Suma tres meses    //Periodo_inicio
        $inicio=$date->copy()->subMonths(3)->startOfMonth();
        $verify=$inicio->format('l');
        $inicio=$verify=="Saturday"?$inicio->addDays(2):($verify=="Sunday"?$inicio->addDay():$inicio);

        //Ultimo del mes habil.  //Resta solo un mes   //Periodo_fin
        $fin=$date->copy()->subMonth()->lastOfMonth();
        $verify_last=$fin->format('l');
        $fin=$verify_last=="Sunday"?$fin->subDays(2):($verify=="Sunday"?$fin->addDay():$fin);

        $informes_all=InvInforme::join("inv_protocolos","inv_informes.id_protocolo","=","inv_protocolos.id_protocolo")
            ->find($id);

        $seguimiento_act=InvActividad::join("inv_seguimiento_act","inv_actividades.id_actividad","=", "inv_seguimiento_act.id_actividad")
            ->join("inv_informes","inv_seguimiento_act.id_informe", "=", "inv_informes.id_informe")
            ->where("inv_informes.id_informe", $id)
            ->get();

        $seguimiento_meta=InvProductose::join("inv_protprod","inv_productose.id_productose","=","inv_protprod.id_productoe")
            ->join("inv_seguimiento_metas","inv_protprod.id_protprod","=","inv_seguimiento_metas.id_protprod")
            ->join("inv_informes","inv_seguimiento_metas.id_informe","=","inv_informes.id_informe")
            ->where("inv_informes.id_informe",$id)
            ->get();

        return view('investigacion.informes.index',compact("inicio","fin","informes_all","seguimiento_act","seguimiento_meta"));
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
     * Función para la validación y guardado de
     * nuevos informes
     */
    public function store(Request $request)
    {
        //VALIDACIONES

        //Validar arreglo en cada posición para comprobar que sea 0, si es 0
        // deshabilitar la validación del documento en esa posición del arreglo.
        $tam_array_act = count($request->id_actividad);
        //Validacion personalizada para que el arreglo tenga un minimo de posiciones que dependen de la cantidad de las actividades y metas
        Validator::extend('array_length_act', function ($attribute, $value, $parameters, $validator) use ($tam_array_act) {
            return count($value) === $tam_array_act;});

        if(isset($request->id_meta))
        {
            $tam_array_meta = count($request->id_meta);
            Validator::extend('array_length_meta', function ($attribute, $value, $parameters, $validator) use ($tam_array_meta) {
                return count($value) === $tam_array_meta;
            });
        }

        if(isset($request->id_meta))    //Verifica si al arreglo existe, en caso de existir, lo valida
        {
            $request->validate([
                'id_meta' => 'required|array',
                'metas_obtenidas' => 'required|array',      //Validando arreglo
                'metas_obtenidas.*' => 'required|numeric|min:0',    //Validando cada elemento del arreglo
                'observacion_metas' => 'required|array',
                'observacion_metas.*' => 'required',
                'doc_metas' => 'required|array|array_length_meta',
                'doc_metas.*' => 'required|mimes:pdf|max:3000',
            ]);
        }
        $request->validate([
            'id_protocolo' => 'required',
            'id_tipo_inf' => 'required',
            'id_actividad' => 'required|array',
            'id_periodo_envio_inf' => 'required',       //
            'act_obtenidas' => 'required|array',
            'act_obtenidas.*' => 'required|numeric|min:0',
            'observacion_act' => 'required|array',
            'observacion_act.*' => 'required',
            'doc_act' => 'required|array|array_length_act',
            'doc_act.*' => 'required|mimes:pdf|max:3000',
            'observacion_gnral' => 'required',
        ]);


        //INFORMES
        $date=Carbon::now();

        //Primero del mes habil   //Suma tres meses    //Periodo_inicio
        $inicio=$date->copy()->subMonths(3)->startOfMonth();
        $verify=$inicio->format('l');
        $inicio=$verify=="Saturday"?$inicio->addDays(2):($verify=="Sunday"?$inicio->addDay():$inicio);

        //Ultimo del mes habil.  //Resta solo un mes   //Periodo_fin
        $fin=$date->copy()->subMonth()->lastOfMonth();
        $verify_last=$fin->format('l');
        $fin=$verify_last=="Sunday"?$fin->subDays(2):($verify=="Sunday"?$fin->addDay():$fin);

        $inicio->format('Y-m-d');

        $inv_informe = InvInforme::create([
            "periodo_inicio"=>$inicio,
            "periodo_fin"=>$fin,
            "fecha_elaboracion"=>$date,
            "observaciones"=>$request->observacion_gnral,
            "id_protocolo"=>$request->id_protocolo,
            "id_tipo_informe"=>$request->id_tipo_inf,
            "id_periodo_envio_inf"=>$request->id_periodo_envio_inf
        ]);


        //METAS
        if(isset($request->id_meta)) {
            foreach ($request->id_meta as $meta) {
                //$documento_meta = $request->file('doc_metas.$meta');
                $ruta_meta = $request->doc_metas[$meta]->store('doc_metas', 'public');
                //dd($request->doc_metas[$meta]->getClientOriginalName());

                $inv_seg_meta = InvSeguimientoMeta::create([
                    "documento" => $ruta_meta,
                    "cantidad_lograda" => $request->metas_obtenidas[$meta],
                    "justificacion" => $request->observacion_metas[$meta],
                    "id_informe" => $inv_informe->id_informe,
                    "id_protprod" => $meta,
                    "id_estado_meta_act" => '0']);
            }
        }


        //Actividades
        foreach ($request->id_actividad as $actividad)
        {
            //dd($request->doc_act[$actividad]);
            //$documentoact = $request->file('doc_act.$actividad');
            $ruta_act= $request->doc_act[$actividad]->store('doc_acts','public');

            $inv_seg_act = InvSeguimientoAct::create([
                "documento" => $ruta_act,
                "cantidad_lograda" => $request->act_obtenidas[$actividad],
                "justificacion" => $request->observacion_act[$actividad],
                "id_informe" => $inv_informe->id_informe,
                "id_actividad" => $actividad,
                "id_estado_meta_act" => '0',
                "comentario" => null
            ]);
        }

        Toastr::success('El informe ha sido registrado correctamente','Exito');

        return (redirect()->route('investigacion-g-protocolo.index'));
        //return (redirect()->route('investigacion-g-protocolo.index', compact("inv_informe")));

        //print_r($request->observacion_gnral);
        //dd($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //Arreglo para mostrar el texto de los meses
        $meses = [
            'January' => 'Enero',
            'February' => 'Febrero',
            'March' => 'Marzo',
            'April' => 'Abril',
            'May' => 'Mayo',
            'June' => 'Junio',
            'July' => 'Julio',
            'August' => 'Agosto',
            'September' => 'Septiembre',
            'October' => 'Octubre',
            'November' => 'Noviembre',
            'December' => 'Diciembre'
        ];

        $metas_all=InvProductose::join("inv_protprod","inv_productose.id_productose","=","inv_protprod.id_productoe")
            ->join("inv_protocolos","inv_protprod.id_protocolo","=","inv_protocolos.id_protocolo")
            ->where("inv_protocolos.id_protocolo",$id)
            ->whereRaw("inv_protprod.fecha >= DATE_SUB(curdate(), INTERVAL 3 MONTH)")
            ->whereRaw("inv_protprod.fecha <= curdate()")
            ->select("inv_protprod.id_protprod","inv_productose.descripcion_pe","inv_protprod.fecha")
            ->get();

        //dd($metas_all);

        foreach ($metas_all as $meta){
            // Convertimos la fecha inicial a un objeto DateTime
            $fecha = new DateTime($meta->fecha);

            // Obtenemos el nombre del mes en español
            $mes = $fecha->format('F');
            // Reemplazamos el valor de `f_inicial` con el nombre del mes en español
            $meta->mes_texto = $meses[$mes];
        }
        // Ordenamos la colección por el valor original `f_inicial` para mantener el orden cronológico
        $actividades_all = $metas_all->sortBy('fecha')->values();


        $actividades_all=InvActividad::where("id_protocolo", $id)
            ->whereRaw("f_final >= DATE_SUB(curdate(), INTERVAL 3 MONTH)")
            ->whereRaw("f_final <= curdate()")
            ->get();

        //AGREGAR Y ORDENAR EL MES A LA ACTIVIDAD
        foreach ($actividades_all as $actividad) {
            // Convertimos la fecha inicial a un objeto DateTime
            $fecha = new DateTime($actividad->f_inicial);

            // Obtenemos el nombre del mes en español
            $mes = $fecha->format('F');
            // Reemplazamos el valor de `f_inicial` con el nombre del mes en español
            $actividad->mes_texto = $meses[$mes];
        }
        // Ordenamos la colección por el valor original `f_inicial` para mantener el orden cronológico
        $actividades_all = $actividades_all->sortBy('f_inicial')->values();





        $protocolo=InvProtocolo::find($id);
        /*dd($protocolos_all);*/

        //Periodo
        $date=Carbon::now();

        //Primero del mes habil   //Suma tres meses    //Periodo_inicio
        $inicio=$date->copy()->subMonths(3)->startOfMonth();
        $verify=$inicio->format('l');
        $inicio=$verify=="Saturday"?$inicio->addDays(2):($verify=="Sunday"?$inicio->addDay():$inicio);

        //Ultimo del mes habil.  //Resta solo un mes   //Periodo_fin
        $fin=$date->copy()->subMonth()->lastOfMonth();
        $verify_last=$fin->format('l');
        $fin=$verify_last=="Sunday"?$fin->subDays(2):($verify=="Sunday"?$fin->addDay():$fin);

        $inv_periodo_envio_inf = InvPeriodoEnvioInf::where('fecha_inicio','<=', date("Y-m-d"))->where('fecha_fin', '>=', date("Y-m-d"))->first();

        $now = Carbon::now();
        $instituciones=InvProyectoVinculacion::whereNotNull("convenio")->get();
        $usuarios_alumnos = User::join('gnral_alumnos', 'users.id', '=', 'gnral_alumnos.id_usuario')
            ->where('tipo_usuario', 1)
            ->whereDate('users.created_at', '>=', $now->copy()->subYears(5))
            ->whereDate('users.created_at', '<', $now)
            ->whereNotNull("gnral_alumnos.nombre")
            ->whereNotNull("gnral_alumnos.apaterno")
            ->whereNotNull("gnral_alumnos.amaterno")
            ->selectRaw("users.id as value, CONCAT(gnral_alumnos.nombre, ' ', gnral_alumnos.apaterno, ' ', gnral_alumnos.amaterno) as label")
            ->get();
        $usuarios_docentes = User::join('gnral_personales','users.id','gnral_personales.tipo_usuario')
            ->where('users.tipo_usuario',2)
            ->whereNotNull("gnral_personales.nombre")
            ->select('users.id as value',"gnral_personales.nombre as label")
            ->get(); //Usuarios docentes

        /*
         * $documento = InvSeguimientoAct::where('id_seguimiento_act',120)
            ->select('documento')
            ->first();
        //dd($documento->all());

        $url = Storage::url($documento->documento);
        //dd($url);
        */

        return view('investigacion.informes.create', compact("metas_all", "actividades_all", "protocolo","inicio","fin","inv_periodo_envio_inf","instituciones","usuarios_alumnos","now","usuarios_docentes"));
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
     * Función para la validación y actualización de
     * informes
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'fecha_inicio' => 'required',
            'fecha_fin' => 'required',
            'id_tipo' => 'required',
            'descripcion' => 'required'
        ]);

        InvInforme::where('id_informe',$request->id_informe)->update([
            'fecha_fin' => $request->fecha_fin,
            'fecha_inicio' => $request->fecha_inicio,
            'id_tipo' => $request->id_tipo,
            'descripcion' => $request->descripcion
        ]);

        Toastr::success('El informe ha sido registrado correctamente','Exito');
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     * Función que elimina un informe
     * Si el informe tiene informes de protocolo
     * relacionados, este registro no puede ser eliminado
     * La restricción para esta eliminacion se encuentra
     * el el index.blade
     */
    public function destroy($id)
    {
        $informe = InvInforme::where('id_informe',$id)->delete();

        Toastr::success('El informe ha sido eliminado correctamente','Exito');
        return redirect()->back();
    }
}
