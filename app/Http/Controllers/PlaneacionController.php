<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\GnralMaterias;
use App\Models\PlanDiasNoLaborale;
use App\Models\PlanEncabezado;
use App\Models\PlanEstraSesion;
use App\Models\PlanEstrategia;
use App\Models\PlanProdSesion;
use App\Models\PlanProducto;
use App\Models\PlanProyectoPractica;
use App\Models\PlanSecuenciaDidactica;
use App\Models\PlanSubSesion;
use App\Models\PlanTemario;
use App\Models\PlanUnidade;
use App\Models\Planeacion;
use App\Models\User;
use App\Models\actividades_sesion;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use PDF;


class PlaneacionController extends Controller
{
    protected function edit(Request $request, $id_temario)
    {
        $temario = PlanTemario::findOrFail($id_temario);
        //return $temario;
        $temas = PlanTemario::temasPlaneacion($temario->id_materia);
        //return $temas;
        return redirect()->back()->with(['temas_doc' => true, "subtema" => $temas]);
    }
    protected function sistemaEva(Request $request, $id_unidad, $grupo){
        $unidad = PlanUnidade::findOrFail($id_unidad);
        $ponderacion = PlanProyectoPractica::where('id_unidad','=', $id_unidad)
        ->where('grupo','=', $grupo)
        ->get();
        return redirect()->back()->with(['sistema'=>true, 'id_unidad'=> $id_unidad, 'grupo'=>$grupo, 'unidad'=>$unidad, 'ponderacion' => $ponderacion]);
    }

    protected function fechaEva(Request $request,$id_unidad, $grupo){
        $unidad = PlanUnidade::findOrFail($id_unidad);
        $fechas_no_laborales = Planeacion::fechas_no_laborales(session('id_docente'), session('id_periodo'), session('id_periodo_carrera'));
        $fechas_sesion = Planeacion::fechas_sesion($unidad->id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        $fecha_evaluacion_no_disp = Planeacion::fechas_eva($unidad->id_temario, $grupo);
        foreach ($fecha_evaluacion_no_disp as $key => $fecha ) {
            foreach ($fecha as $key => $f) {
                $fecha_eval = Carbon::createFromFormat('Y-m-d', $f->fecha_evaluacion)->format('d-m-Y');
                $fecha_rev = Carbon::createFromFormat('Y-m-d', $f->fecha_revision)->format('d-m-Y');
                $fechaa_ent = Carbon::createFromFormat('Y-m-d', $f->fecha_entrega)->format('d-m-Y');

                $f['fecha_evaluacion'] = $fecha_eval;
                $f['fecha_revision'] = $fecha_rev;
                $f['fecha_entrega'] = $fechaa_ent;
            }
        }
        foreach ($fechas_sesion as $key => $fecha ) {
            foreach ($fecha as $key => $f) {
                $fechaa = Carbon::createFromFormat('Y-m-d', $f->fecha_sesion)->format('d-m-Y');
                $f['fecha_sesion'] = $fechaa;
            }
        }

        return redirect()->back()->with(['fecha_eva'=>true, 'id_unidad'=> $id_unidad, 'grupo'=>$grupo, 'fechas_disp'=>$fechas_no_laborales, 'fechas_no_disp'=>$fechas_sesion, 'unidad'=> $unidad, "fecha_evaluacion_no_disp"=> $fecha_evaluacion_no_disp]);
    }

    protected function EditfechaEva(Request $request, $id_unidad, $grupo){
        $unidad = PlanUnidade::findOrFail($id_unidad);
        $fechas_no_laborales = Planeacion::fechas_no_laborales(session('id_docente'), session('id_periodo'), session('id_periodo_carrera'));
        $fechas_sesion = Planeacion::fechas_sesion($unidad->id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        $fecha_evaluacion_no_disp = Planeacion::fechas_eva($unidad->id_temario, $grupo);
        foreach ($fecha_evaluacion_no_disp as $key => $fecha ) {
            foreach ($fecha as $key => $f) {
                $fecha_eval = Carbon::createFromFormat('Y-m-d', $f->fecha_evaluacion)->format('d-m-Y');
                $fecha_rev = Carbon::createFromFormat('Y-m-d', $f->fecha_revision)->format('d-m-Y');
                $fechaa_ent = Carbon::createFromFormat('Y-m-d', $f->fecha_entrega)->format('d-m-Y');

                $f['fecha_evaluacion'] = $fecha_eval;
                $f['fecha_revision'] = $fecha_rev;
                $f['fecha_entrega'] = $fechaa_ent;
            }
        }
        foreach ($fechas_sesion as $key => $fecha ) {
            foreach ($fecha as $key => $f) {
                $fechaa = Carbon::createFromFormat('Y-m-d', $f->fecha_sesion)->format('d-m-Y');
                $f['fecha_sesion'] = $fechaa;
            }
        }

        return redirect()->back()->with(['edit_fecha_eva'=>true, 'id_unidad'=> $id_unidad, 'grupo'=>$grupo, 'fechas_disp'=>$fechas_no_laborales, 'fechas_no_disp'=>$fechas_sesion, 'unidad'=> $unidad, "fecha_evaluacion_no_disp"=> $fecha_evaluacion_no_disp]);
    }
    protected function editPlanea (Request $request,$id_temario, $id_unidad, $grupo){
        //return $id_unidad;
       // dd($request);
        $temario = PlanTemario::findOrFail($id_temario);
        $temas = PlanTemario::temasPlaneacion($temario->id_materia, $id_unidad);
        $estrategias = PlanEstrategia::all();
        $productos = PlanProducto::all();
        $fechas_no_laborales = Planeacion::fechas_no_laborales(session('id_docente'), session('id_periodo'), session('id_periodo_carrera'));
        $fechas_sesion = Planeacion::fechas_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        $sub_sesion = Planeacion::subtemas_sesion_ID($id_temario, session('id_periodo'), session('id_carrera'), $grupo, $id_unidad);
        $estra_sesion = Planeacion::estrategias_sesion_ID($id_temario, session('id_periodo'), session('id_carrera'), $grupo, $id_unidad);
        $prod_sesion = Planeacion::productos_sesion_ID($id_temario, session('id_periodo'), session('id_carrera'), $grupo, $id_unidad);
        $fecha_eva = Planeacion::fechas_eva($id_temario, $grupo);

        foreach ($fecha_eva as $key => $fecha ) {
            foreach ($fecha as $key => $f) {
                $fecha_eval = Carbon::createFromFormat('Y-m-d', $f->fecha_evaluacion)->format('d-m-Y');
                $fecha_rev = Carbon::createFromFormat('Y-m-d', $f->fecha_revision)->format('d-m-Y');
                $fechaa_ent = Carbon::createFromFormat('Y-m-d', $f->fecha_entrega)->format('d-m-Y');

                $f['fecha_evaluacion'] = $fecha_eval;
                $f['fecha_revision'] = $fecha_rev;
                $f['fecha_entrega'] = $fechaa_ent;
            }
        }
        //return compact(['sub_sesion', 'temas']);
        //return $temas;
        //$fechas_sesion = Planeacion::fechas_sesion($id_temario, $this->id_periodo, session('id_carrera'), $grupo);
        //return compact([ 'prod_sesion', 'sub_sesion', 'estra_sesion']
        foreach ($temas[0]['unidades'] as $key => $value) {
            $value['select'] = false;
        }
        foreach ($fechas_sesion as $key => $fecha ) {
            foreach ($fecha as $key => $f) {
                $fechaa = Carbon::createFromFormat('Y-m-d', $f->fecha_sesion)->format('d-m-Y');
                $f['fecha_sesion'] = $fechaa;
            }
        }
        //return $fechas_sesion;
        foreach ($temas[0]['unidades'] as $key => $value) {
            foreach ($sub_sesion as $key => $s) {
                if ($s->subtema == $value->descripcion) {
                    $value['select'] = true;
                }
            }
        }
        $temas_doc=true;
        $subtema=$temas;
        $fecha_eva_no=$fecha_eva;
        //return $temas;
    //dd(session()->all());
        return redirect()->back()->with(compact('temas_doc' , "subtema",
                                        "estrategias", "productos" ,
                                        "fechas_no_laborales" ,
                                        "fechas_sesion", 'sub_sesion' ,
                                        'estra_sesion', 'prod_sesion',
                                        'fecha_eva_no'));
    }

    protected function store(Request $request){
     $v = $request->validate([
            'fecha' => 'required',
            'subtemaSelected' => 'required',
            'estrategiaSelected' => 'required',
            'productoSelected' => 'required',
            'tipoDeHora' => 'required'
        ]);
        $request['fecha'] = Carbon::createFromFormat('d-m-Y', $request->fecha)->format('Y-m-d');
        if ($request->tipoDeHora == 1) {
            $hora_teo = 1;
            $hora_prac = 0;
        }else{
            $hora_prac = 1;
            $hora_teo = 0;
        }
        $idPlnSecDidact = DB::table('plan_secuencia_didacticas')->insertGetId([
            'id_encabezado' => $request->id_encabezado,
            'horas_teoria' => $hora_teo,
            'horas_practica' => $hora_prac,
            'fecha_sesion' => $request->fecha,
            'numero_sesion' => $request->numeroSesion
        ]);

        foreach($request->subtemaSelected as $subtema){
            $planSubSesion = PlanSubSesion::create([
                'id_secuencia'    => $idPlnSecDidact,
                'id_subtema'    => $subtema
            ]);
        }
        foreach ($request->estrategiaSelected as $estrategia) {
            $planEstrategia = PlanEstraSesion::create([
                'id_secuencia'    => $idPlnSecDidact,
                'id_estrategia'     => $estrategia
            ]);
        }
        foreach ($request->productoSelected as $producto) {
            $planProd = PlanProdSesion::create([
                'id_secuencia'    => $idPlnSecDidact,
                'id_productos'      => $producto
            ]);
        }
        return redirect()->back();
    }

    public function downloadPdf(Request $request, $id_temario, $grupo)
    {
        $temario = PlanTemario::findOrFail($id_temario);
        $datos_mat = PlanTemario::datos_m($temario->id_materia);
        $unidades = PlanTemario::temas($temario->id_unidad);
        // datos de materia
        $vista_docente = GnralMaterias::vista_docente(session('id_docente'), session('id_periodo')); // datos de docente Nombre, Carrera, Periodo, Id_Periodo
        $datos_materia_docente = Planeacion::datos_mat_docente($id_temario, session('id_periodo'), session('id_carrera'), session('id_docente'), $grupo);//id_personal,materia,descripcion,grupo,competencia_d,fuentes_i, id_temario
        $fechas_no_laborales = Planeacion::fechas_no_laborales(session('id_docente'), session('id_periodo'), session('id_periodo_carrera'));// fechas es de planeacion
        $planEncabezado = PlanEncabezado::where(['id_personal'=> session('id_docente'), 'id_periodo' => session('id_periodo'), 'id_temario' => $temario->id_temario, 'grupo'=>$grupo])->get();
        $sesion = Planeacion::actividades_sesion2($id_temario, session('id_periodo'), session('id_carrera'), $grupo );
        $fechas_sesion = Planeacion::fechas_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        $productos_sesion = Planeacion::productos_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo );
        $subtemas_sesion = Planeacion::subtemas_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo );
        $estrategias_sesion = Planeacion::estrategias_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo );
        $fecha_eva = Planeacion::fechas_eva($id_temario, $grupo);
        $contenido = Planeacion::contenidoTabla($id_temario, $grupo);
        $pp = Planeacion::proyectoPractica($id_temario, $grupo);
        //return $contenido;
        foreach ($fecha_eva as $key => $fecha ) {
            foreach ($fecha as $key => $f) {
                $fecha_eval = Carbon::createFromFormat('Y-m-d', $f->fecha_evaluacion)->format('d-m-Y');
                $fecha_rev = Carbon::createFromFormat('Y-m-d', $f->fecha_revision)->format('d-m-Y');
                $fechaa_ent = Carbon::createFromFormat('Y-m-d', $f->fecha_entrega)->format('d-m-Y');
                $f['fecha_evaluacion'] = $fecha_eval;
                $f['fecha_revision'] = $fecha_rev;
                $f['fecha_entrega'] = $fechaa_ent;
            }
        }

        foreach ($sesion as $key => $ses) {
            foreach ($ses as $key => $s) {
                $fecha = Carbon::createFromFormat('Y-m-d', $s->fecha_sesion)->format('d-m-Y');
                $s['fecha_sesion'] = $fecha;
            }
        }
        foreach ($fechas_sesion as $key => $fecha ) {
            foreach ($fecha as $key => $f) {
                $fechaa = Carbon::createFromFormat('Y-m-d', $f->fecha_sesion)->format('d-m-Y');
                $f['fecha_sesion'] = $fechaa;
            }
        }
        foreach ($productos_sesion as $key => $producto) {
            foreach ($producto as $key => $p) {
                $fecha = Carbon::createFromFormat('Y-m-d', $p->fecha_sesion)->format('d-m-Y');
                $p['fecha_sesion'] = $fecha;
            }
        }
        foreach ($subtemas_sesion as $key => $sub) {
            foreach ($sub as $key => $s) {
                $fecha = Carbon::createFromFormat('Y-m-d', $s->fecha_sesion)->format('d-m-Y');
                $s['fecha_sesion'] = $fecha;
            }
        }
        foreach ($estrategias_sesion as $key => $est) {
            foreach ($est as $key => $e) {
                $fecha = Carbon::createFromFormat('Y-m-d', $e->fecha_sesion)->format('d-m-Y');
                $e['fecha_sesion'] = $fecha;
            }
        }

        if (count($planEncabezado)==0) {
            $encabezado = PlanEncabezado::create([
                'id_carrera' => session('id_carrera'),
                'id_periodo' => session('id_periodo'),
                'id_temario' => $id_temario,
                'grupo' => $grupo,
                'id_personal' => session('id_docente')
            ]);
            $planEncabezado = PlanEncabezado::where(['id_personal'=> session('id_docente'), 'id_periodo' => session('id_periodo'), 'id_temario' => $temario->id_temario, 'grupo'=>$grupo])->get();
        }


        //return view('planeacion.genera_pdf', compact("datos_materia_docente", "fechas_no_laborales", "vista_docente", "datos_mat", "planEncabezado", "sesion", "fechas_no_laborales", "fechas_sesion", "productos_sesion", "subtemas_sesion", "estrategias_sesion"));
        //
        $pdf = PDF::loadView('planeacion.genera_pdf', compact("datos_materia_docente", "fechas_no_laborales", "vista_docente", "datos_mat", "planEncabezado", "sesion", "fechas_no_laborales", "fechas_sesion", "productos_sesion", "subtemas_sesion", "estrategias_sesion", "fecha_eva", "contenido", "pp", "unidades")); //carga la vista para generar el pdf con la informacion en el compact
        $pdf->set_paper('a4', 'landscape');
        return $pdf->stream('prueba'); //genera la vista del pdf
        //return $pdf->download('planeacion.pdf'); //realiza la descarga automaticamente
    }
}
