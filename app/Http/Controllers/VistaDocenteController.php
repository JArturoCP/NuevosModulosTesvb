<?php
namespace App\Http\Controllers;
use App\Models\GnralMaterias;
use App\Models\PlanControlAdmin;
use App\Models\PlanEncabezado;
use App\Models\PlanTemario;
use App\Models\PlanUnidade;
use App\Models\Plan_sistema_evaluacion;
use App\Models\Planeacion;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class VistaDocenteController extends Controller
{
    public function index(Request $request)
    {
        $vista_docente = GnralMaterias::vista_docente( session('id_docente'),session('id_periodo'));
        $materias_carrera = GnralMaterias::materias_carrera( session('id_docente'), session('id_periodo'));
        $materias_carrera;
        return view('vista_docente.index', compact('vista_docente', 'materias_carrera'));
    }

    protected function Listarcarrera(Request $request, $id_carrera)
    {
        $encabezado = PlanEncabezado::where('id_carrera', $id_carrera)->get();
        //return $encabezado;
        $vista_docente = GnralMaterias::vista_docente( session('id_docente'), session('id_periodo'));
        $materias_docente = GnralMaterias::materias_docente( session('id_docente'), session('id_periodo'));
        $planEncabezado = PlanEncabezado::where(['id_personal'=>  session('id_docente'), 'id_periodo' => session('id_periodo')])->get();
        //return $planEncabezado;
        $materias = PlanEncabezado::materias_docente($id_carrera);
        $materiasGrup = $materias->groupBy('descripcion');
        //return compact("vista_docente", "materias_docente", "materias", "materiasGrup");
        //return $materias_docente;
        return view("vista_docente.planear", compact("vista_docente", "materias", "materias_docente"));
    }

    public function datos_matDoc(Request $request, $id_temario, $grupo)//get temario
    {
       // dd(session()->all());
        //return $request->grupo;
        $temario = PlanTemario::findOrFail($id_temario);
        $datos_mat = PlanTemario::datos_m($temario->id_materia); // datos de materia
        $subtemas =PlanTemario::temas($temario->id_materia);
        $vista_docente = GnralMaterias::vista_docente(session('id_docente'), session('id_periodo')); // datos de docente Nombre, Carrera, Periodo, Id_Periodo
        $datos_materia_docente = Planeacion::datos_mat_docente($id_temario, session('id_periodo'), session('id_carrera'),  session('id_docente'), $grupo);//id_personal,materia,descripcion,grupo,competencia_d,fuentes_i, id_temario
        //return $datos_materia_docente;
        $fechas_no_laborales = Planeacion::fechas_no_laborales( session('id_docente'), session('id_periodo'), session('id_periodo_carrera'));// fechas es de planeacion
        //dd($fechas_no_laborales);
        $planEncabezado = PlanEncabezado::where(['id_personal'=>  session('id_docente'), 'id_periodo' => session('id_periodo'), 'id_temario' => $temario->id_temario, 'grupo'=>$grupo])->get();
        $sesion = Planeacion::actividades_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        //return $sesion;
        foreach($sesion as $ss){
            $total_p = 0;
            $total_t = 0;
            foreach($ss as $s){
                if($s->horas_practica ){
                    $total_p++;
                }else{
                    $total_t++;
                }
            }
            $ss['total_t'] = $total_t;
            $ss['total_p'] = $total_p;
        }
        //return $sesion;
        // $contenido = Plan_sistema_evaluacion::where(['id_unidad'=>$unidades[0]])->get();
        //$sist_eval = Plan_sistema_evaluacion::where(['id_temario'=>$id_temario, 'grupo'=>$request->grupo])->get();
        $contenido = Planeacion::contenidoTabla($id_temario, $grupo);
        $fecha_eva = Planeacion::fechas_eva($id_temario, $grupo);
        $pp = Planeacion::proyectoPractica($id_temario, $grupo);
        //return $pp;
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

        //  return $evaluacion;
        //return $contenido;
        //return $sesion;
        //return $request->grupo;
        //return $fechas_sesion;
        $productos_sesion = Planeacion::productos_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo );
        $subtemas_sesion = Planeacion::subtemas_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo );
        $estrategias_sesion = Planeacion::estrategias_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo );
        $fechas_sesion = Planeacion::fechas_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo);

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

        //return $fechas_no_laborales;
        //return $fechas_sesion;
        //return compact(['sesion', 'fechas_sesion']);
        //return compact(['sesion', 'productos_sesion', 'subtemas_sesion', 'estrategias_sesion']);

        ///return $planEncabezado;
        if (count($planEncabezado)==0) {
            $encabezado = PlanEncabezado::firstOrCreate([
                'id_carrera' => session('id_carrera'),
                'id_periodo' => session('id_periodo'),
                'id_temario' => $id_temario,
                'grupo' => $grupo,
                'id_personal' =>  session('id_docente')
            ]);
            $planEncabezado = PlanEncabezado::where(['id_personal'=>  session('id_docente'), 'id_periodo' => session('id_periodo'), 'id_temario' => $temario->id_temario, 'grupo'=>$grupo])->get();
        }

        return view("vista_docente.modal_planear", compact("datos_materia_docente", "fechas_no_laborales", "vista_docente", "datos_mat", "planEncabezado", "sesion", "fechas_no_laborales", "fechas_sesion", "productos_sesion", "subtemas_sesion", "estrategias_sesion", "contenido", "fecha_eva", "pp", "subtemas"));
        //return compact("datos_materia_docente", "fechas_no_laborales", "vista_docente", "datos_mat", "planEncabezado");
    }

}
