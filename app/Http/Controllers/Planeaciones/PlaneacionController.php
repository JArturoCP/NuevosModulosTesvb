<?php

namespace App\Http\Controllers\Planeaciones;

use App\Http\Controllers\Controller;
use App\Models\actividades_sesion;
use App\Models\GnralMaterias;
use App\Models\Planeaciones\plan_sistema_evaluacion;
use App\Models\Planeaciones\Planeacion;
use App\Models\Planeaciones\PlanEncabezado;
use App\Models\Planeaciones\PlanEstraSesion;
use App\Models\Planeaciones\PlanEstrategia;
use App\Models\Planeaciones\PlanProdSesion;
use App\Models\Planeaciones\PlanProducto;
use App\Models\Planeaciones\PlanSecuenciaDidactica;
use App\Models\Planeaciones\PlanSubSesion;
use App\Models\Planeaciones\PlanTemario;
use App\Models\Planeaciones\PlanUnidade;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use PDF;


class PlaneacionController extends Controller
{
    /*function __construct()
    {
        $this->middleware('permission:Planeacion Ver Planeacion|Planeacion Crear Planeacion|Planeacion Editar Planeacion|Planeacion Borrar Planeacion', ['only' => ['index']]);
        $this->middleware('permission:Planeacion Crear Planeacion', ['only' => ['create', 'store']]);
        $this->middleware('permission:Planeacion Editar Planeacion', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Planeacion Borrar Planeacion', ['only' => ['destroy']]);
    }*/

    protected function edit(Request $request, $id_temario)
    {
        $temario = PlanTemario::findOrFail($id_temario);
        $temas = PlanTemario::temasPlaneacion($temario->id_materia);
        return redirect()->back()->with(['temas_doc' => true, "subtema" => $temas]);
    }


    protected function fechaEva(Request $request, $id_unidad, $grupo)
    {

        $unidad = PlanUnidade::findOrFail($id_unidad);
        $temario = PlanTemario::findOrFail($unidad->id_temario);
        //dd($temario);
        $fechas_no_laborales = Planeacion::fechas_no_laborales(session('id_docente'), session('id_periodo'), session('id_periodo_carrera'), $grupo, $temario->id_materia);
        $fechas_sesion = Planeacion::fechas_sesion($unidad->id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        $fecha_evaluacion_no_disp = Planeacion::fechas_eva($unidad->id_temario, $grupo);
        foreach ($fecha_evaluacion_no_disp as $key => $fecha) {
            foreach ($fecha as $key => $f) {
                $fecha_eval = Carbon::createFromFormat('Y-m-d', $f->fecha_evaluacion)->format('d-m-Y');
                $fecha_rev = Carbon::createFromFormat('Y-m-d', $f->fecha_revision)->format('d-m-Y');
                $fechaa_ent = Carbon::createFromFormat('Y-m-d', $f->fecha_entrega)->format('d-m-Y');
                $f['fecha_evaluacion'] = $fecha_eval;
                $f['fecha_revision'] = $fecha_rev;
                $f['fecha_entrega'] = $fechaa_ent;
            }
        }
        foreach ($fechas_sesion as $key => $fecha) {
            foreach ($fecha as $key => $f) {
                $fechaa = Carbon::createFromFormat('Y-m-d', $f->fecha_sesion)->format('d-m-Y');
                $f['fecha_sesion'] = $fechaa;
            }
        }
        return redirect()->back()->with(['fecha_eva' => true, 'id_unidad' => $id_unidad, 'grupo' => $grupo, 'fechas_disp' => $fechas_no_laborales, 'fechas_no_disp' => $fechas_sesion, 'unidad' => $unidad, "fecha_evaluacion_no_disp" => $fecha_evaluacion_no_disp]);
    }

    protected function EditfechaEva(Request $request, $id_unidad, $grupo)
    {
        $unidad = PlanUnidade::findOrFail($id_unidad);
        $fechas_no_laborales = Planeacion::fechas_no_laborales(session('id_docente'), session('id_periodo'), session('id_periodo_carrera'));
        $fechas_sesion = Planeacion::fechas_sesion($unidad->id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        $fecha_evaluacion_no_disp = Planeacion::fechas_eva($unidad->id_temario, $grupo);
        foreach ($fecha_evaluacion_no_disp as $key => $fecha) {
            foreach ($fecha as $key => $f) {
                $fecha_eval = Carbon::createFromFormat('Y-m-d', $f->fecha_evaluacion)->format('d-m-Y');
                $fecha_rev = Carbon::createFromFormat('Y-m-d', $f->fecha_revision)->format('d-m-Y');
                $fechaa_ent = Carbon::createFromFormat('Y-m-d', $f->fecha_entrega)->format('d-m-Y');

                $f['fecha_evaluacion'] = $fecha_eval;
                $f['fecha_revision'] = $fecha_rev;
                $f['fecha_entrega'] = $fechaa_ent;
            }
        }
        foreach ($fechas_sesion as $key => $fecha) {
            foreach ($fecha as $key => $f) {
                $fechaa = Carbon::createFromFormat('Y-m-d', $f->fecha_sesion)->format('d-m-Y');
                $f['fecha_sesion'] = $fechaa;
            }
        }
        return redirect()->back()->with(['edit_fecha_eva' => true, 'id_unidad' => $id_unidad, 'grupo' => $grupo, 'fechas_disp' => $fechas_no_laborales, 'fechas_no_disp' => $fechas_sesion, 'unidad' => $unidad, "fecha_evaluacion_no_disp" => $fecha_evaluacion_no_disp]);
    }

    protected function editPlanea(Request $request, $id_temario, $id_unidad, $grupo)
    {

        $temario = PlanTemario::findOrFail($id_temario);
        $temas = PlanTemario::temasPlaneacion($temario->id_materia, $id_unidad);
        $estrategias = PlanEstrategia::all();
        $productos = PlanProducto::all();
        $fechas_no_laborales = Planeacion::fechas_no_laborales(session('id_docente'), session('id_periodo'), session('id_periodo_carrera'), $grupo, $temario->id_materia);
        $fechas_sesion = Planeacion::fechas_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        $sub_sesion = Planeacion::subtemas_sesion_ID($id_temario, session('id_periodo'), session('id_carrera'), $grupo, $id_unidad);
        $estra_sesion = Planeacion::estrategias_sesion_ID($id_temario, session('id_periodo'), session('id_carrera'), $grupo, $id_unidad);
        $prod_sesion = Planeacion::productos_sesion_ID($id_temario, session('id_periodo'), session('id_carrera'), $grupo, $id_unidad);
        $fecha_eva = Planeacion::fechas_eva($id_temario, $grupo);
        foreach ($fecha_eva as $key => $fecha) {
            foreach ($fecha as $key => $f) {
                $fecha_eval = Carbon::createFromFormat('Y-m-d', $f->fecha_evaluacion)->format('d-m-Y');
                $fecha_rev = Carbon::createFromFormat('Y-m-d', $f->fecha_revision)->format('d-m-Y');
                $fechaa_ent = Carbon::createFromFormat('Y-m-d', $f->fecha_entrega)->format('d-m-Y');

                $f['fecha_evaluacion'] = $fecha_eval;
                $f['fecha_revision'] = $fecha_rev;
                $f['fecha_entrega'] = $fechaa_ent;
            }
        }
        foreach ($temas[0]['unidades'] as $key => $value) {
            $value['select'] = false;
        }
        foreach ($fechas_sesion as $key => $fecha) {
            foreach ($fecha as $key => $f) {
                $fechaa = Carbon::createFromFormat('Y-m-d', $f->fecha_sesion)->format('d-m-Y');
                $f['fecha_sesion'] = $fechaa;
            }
        }
        foreach ($temas[0]['unidades'] as $key => $value) {
            foreach ($sub_sesion as $key => $s) {
                if ($s->subtema == $value->descripcion) {
                    $value['select'] = true;
                }
            }
        }
        $temas_doc = true;
        $subtema = $temas;
        $fecha_eva_no = $fecha_eva;


        return redirect()->back()->with(compact('temas_doc', "subtema", "estrategias", "productos", "fechas_no_laborales"
            , "fechas_sesion", 'sub_sesion', 'estra_sesion', 'prod_sesion', 'fecha_eva_no'));
    }


    protected function store(Request $request)
    {
        // Validar los datos del formulario
        $v = $request->validate([
            'fecha' => 'required',
            'subtemaSelected' => 'required',
            'estrategiaSelected' => 'required',
            'productoSelected' => 'required',
            'tipoDeHora' => 'required|array' // Asegurarse de que es un array para múltiples opciones
        ]);

        // Convertir la fecha al formato correcto
        $request['fecha'] = Carbon::createFromFormat('d-m-Y', $request->fecha)->format('Y-m-d');

        // Inicializar variables para horas teóricas y prácticas
        $hora_teo = 0;
        $hora_prac = 0;

        // Iterar sobre los tipos de hora seleccionados
        foreach ($request->tipoDeHora as $tipo) {
            if ($tipo == 1) {
                $hora_teo = 1; // Si selecciona teoría
            }
            if ($tipo == 2) {
                $hora_prac = 1; // Si selecciona práctica
            }
        }

        // Insertar un solo registro con horas teóricas y prácticas
        $idPlnSecDidact = DB::table('plan_secuencia_didacticas')->insertGetId([
            'id_encabezado' => $request->id_encabezado,
            'horas_teoria' => $hora_teo,
            'horas_practica' => $hora_prac,
            'fecha_sesion' => $request->fecha,
            'numero_sesion' => $request->numeroSesion,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Guardar subtemas asociados a la secuencia didáctica
        foreach ($request->subtemaSelected as $subtema) {
            PlanSubSesion::create([
                'id_secuencia' => $idPlnSecDidact,
                'id_subtema' => $subtema
            ]);
        }

        // Guardar estrategias asociadas a la secuencia didáctica
        foreach ($request->estrategiaSelected as $estrategia) {
            PlanEstraSesion::create([
                'id_secuencia' => $idPlnSecDidact,
                'id_estrategia' => $estrategia
            ]);
        }

        // Guardar productos asociados a la secuencia didáctica
        foreach ($request->productoSelected as $producto) {
            PlanProdSesion::create([
                'id_secuencia' => $idPlnSecDidact,
                'id_productos' => $producto
            ]);
        }


        return redirect()->back();
    }

    public function downloadPdf(Request $request, $id_temario, $grupo)
    {
        // Obtener los datos esenciales
        $temario = PlanTemario::findOrFail($id_temario);
        $datos_mat = PlanTemario::datos_m($temario->id_materia);
        $unidades = PlanTemario::temas($temario->id_unidad);
        $fechas_no_laborales = Planeacion::fechas_no_laborales(session('id_docente'), session('id_periodo'), session('id_periodo_carrera'), $grupo, $temario->id_materia);
        $vista_docente = GnralMaterias::vista_docente(session('id_docente'), session('id_periodo'));
        $datos_materia_docente = Planeacion::datos_mat_docente($id_temario, session('id_periodo'), session('id_carrera'), session('id_docente'), $grupo);

        // Evitar repetición de fechas_no_laborales
        $planEncabezado = PlanEncabezado::firstOrCreate([
            'id_personal' => session('id_docente'),
            'id_periodo' => session('id_periodo'),
            'id_temario' => $temario->id_temario,
            'grupo' => $grupo,
        ], [
            'id_carrera' => session('id_carrera'),
        ]);

        // Consultas para fechas y sesiones
        $sesion = Planeacion::actividades_sesion2($id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        $fechas_sesion = Planeacion::fechas_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        $productos_sesion = Planeacion::productos_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        $subtemas_sesion = Planeacion::subtemas_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        $estrategias_sesion = Planeacion::estrategias_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        $fecha_eva = Planeacion::fechas_eva($id_temario, $grupo);
        $contenido = Planeacion::contenidoTabla($id_temario, $grupo);
        $pp = Planeacion::proyectoPractica($id_temario, $grupo);

        // Consolidar formateo de fechas
        $this->formatearFechasSesion($fecha_eva);
        $this->formatearFechasSesion($sesion);
        $this->formatearFechasSesion($fechas_sesion);
        $this->formatearFechasSesion($productos_sesion);
        $this->formatearFechasSesion($subtemas_sesion);
        $this->formatearFechasSesion($estrategias_sesion);

        // Generar PDF
        $pdf = PDF::loadView('Planeaciones.planeacion.genera_pdf', compact(
            'datos_materia_docente', 'fechas_no_laborales', 'vista_docente', 'datos_mat',
            'planEncabezado', 'sesion', 'fechas_sesion', 'productos_sesion',
            'subtemas_sesion', 'estrategias_sesion', 'fecha_eva', 'contenido', 'pp', 'unidades'
        ));

        $pdf->set_paper('a4', 'landscape');
        return $pdf->stream('prueba');
    }

// Función para formatear las fechas de diferentes colecciones
    private function formatearFechasSesion(&$coleccion)
    {
        foreach ($coleccion as &$items) {
            foreach ($items as &$item) {
                if (isset($item->fecha_sesion)) {
                    $item->fecha_sesion = Carbon::createFromFormat('Y-m-d', $item->fecha_sesion)->format('d-m-Y');
                }
                if (isset($item->fecha_evaluacion)) {
                    $item->fecha_evaluacion = Carbon::createFromFormat('Y-m-d', $item->fecha_evaluacion)->format('d-m-Y');
                }
                if (isset($item->fecha_revision)) {
                    $item->fecha_revision = Carbon::createFromFormat('Y-m-d', $item->fecha_revision)->format('d-m-Y');
                }
                if (isset($item->fecha_entrega)) {
                    $item->fecha_entrega = Carbon::createFromFormat('Y-m-d', $item->fecha_entrega)->format('d-m-Y');
                }
            }
        }
    }
}
