<?php

namespace App\Http\Controllers\Planeaciones;

use App\Http\Controllers\Controller;
use App\Models\actividades_sesion;
use App\Models\GnralMaterias;
use App\Models\Planeaciones\DiscapacidadDescripcion;
use App\Models\Planeaciones\Plan_ejes;
use App\Models\Planeaciones\Plan_factores;
use App\Models\Planeaciones\plan_sistema_evaluacion;
use App\Models\Planeaciones\PlanControlAdmin;
use App\Models\Planeaciones\Planeacion;
use App\Models\Planeaciones\PlanEncabezado;
use App\Models\Planeaciones\PlanEstraSesion;
use App\Models\Planeaciones\PlanEstrategia;
use App\Models\Planeaciones\PlanEventos;
use App\Models\Planeaciones\PlanEventosSesion;
use App\Models\Planeaciones\PlanIndices;
use App\Models\Planeaciones\PlanProdSesion;
use App\Models\Planeaciones\PlanResDiagnostico;
use App\Models\Planeaciones\PlanSecuenciaDidactica;
use App\Models\Planeaciones\PlanSubSesion;
use App\Models\Planeaciones\PlanSubtema;
use App\Models\Planeaciones\PlanTemario;
use App\Models\Planeaciones\PlanUnidade;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use PDF;
use Codedge\Fpdf\Fpdf\Fpdf;
use Illuminate\Support\Facades\Storage;  // Asegúrate de importar Storage

class PlaneacionDidacticaPdf extends Fpdf
{
    public function Footer()
    {
        $this->SetY(-10);
        $this->SetFont('Arial', 'I', 8);

        $this->Cell(
            0,
            5,
            utf8_decode('F54-PSGOE-13 V. 1 31/10/2023'),
            0,
            0,
            'R'
        );
    }
}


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

    protected function fechaEva(Request $request, $id_unidad, $grupo, $id_encabezado)
    {

        $unidad = PlanUnidade::findOrFail($id_unidad);

        $temario = PlanTemario::findOrFail($unidad->id_temario);

        $fechas_no_laborales = Planeacion::fechas_no_laborales(
            session('id_docente'),
            session('id_periodo'),
            session('id_periodo_carrera'),
            $grupo,
            $temario->id_materia
        );
        $fechas_sesion = Planeacion::fechas_sesion(
            $unidad->id_temario,
            session('id_periodo'),
            session('id_carrera'),
            $grupo
        );

        /*
         * Fechas de sesiones registradas directamente en plan_secuencia_didacticas.
         * Esto evita que una fecha quede disponible para evaluación cuando la sesión
         * fue planeada sin estrategia o sin producto.
         */
        $fechas_sesion_directas = DB::table('plan_secuencia_didacticas')
            ->where('id_encabezado', $id_encabezado)
            ->whereNotNull('fecha_sesion')
            ->select('fecha_sesion')
            ->distinct()
            ->get();

        $fecha_evaluacion_no_disp = Planeacion::fechas_eva($unidad->id_temario, $grupo, $id_encabezado);

        foreach ($fecha_evaluacion_no_disp as &$f) {
            $f['fecha_evaluacion'] = Carbon::createFromFormat('Y-m-d', $f->fecha_evaluacion)->format('d-m-Y');
            $f['fecha_revision'] = Carbon::createFromFormat('Y-m-d', $f->fecha_revision)->format('d-m-Y');
            $f['fecha_entrega'] = Carbon::createFromFormat('Y-m-d', $f->fecha_entrega)->format('d-m-Y');
        }

        foreach ($fechas_sesion as &$fechas) {
            foreach ($fechas as &$f) {
                $f['fecha_sesion'] = Carbon::createFromFormat('Y-m-d', $f->fecha_sesion)->format('d-m-Y');
            }
        }

        foreach ($fechas_sesion_directas as $f) {
            $f->fecha_sesion = Carbon::createFromFormat('Y-m-d', $f->fecha_sesion)->format('d-m-Y');
        }

        if ($fechas_sesion instanceof \Illuminate\Support\Collection) {
            $fechas_sesion->push($fechas_sesion_directas);
        } else {
            $fechas_sesion[] = $fechas_sesion_directas;
        }
        /*
         * Fechas de la unidad posterior estrictamente consecutiva.
         * Regla funcional: unidad 1 solo comparte con 2, 2 con 3, 3 con 4, etc.
         * Nunca se permite saltar de 1 a 3, de 1 a 4, etc.
         */
        $fechas_unidad_anterior = $this->obtenerFechasUnidadPosteriorConsecutiva(
            $unidad,
            $grupo,
            $id_encabezado
        );

        return redirect()->back()->with([
            'fecha_eva' => true,
            'id_unidad' => $id_unidad,
            'grupo' => $grupo,
            'unidad_anterior' => $fechas_unidad_anterior,
            'fechas_disp' => $fechas_no_laborales,
            'fechas_no_disp' => $fechas_sesion,
            'unidad' => $unidad,
            'fecha_evaluacion_no_disp' => $fecha_evaluacion_no_disp,
        ]);

    }

    /*public function mostrarVista()
    {

        return view('planeaciones.vista_docente.modal_fechas_eva', [
            'unidad_actual' => $unidad_actual,
            'fechas_unidad_anterior' => $fechas_unidad_anterior,
            'fechas_no_laborales' => session('fechas_disp', []),
            'fechas_no_disp' => session('fechas_no_disp', []),
            'fecha_evaluacion_no_disp' => session('fecha_evaluacion_no_disp', []),
        ]);
    }*/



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

    protected function editPlanea(Request $request, $id_temario, $id_unidad, $grupo, $id_encabezado)
    {
        // dd(session()->all());

        $plan_encabezado = PlanEncabezado::find($id_encabezado);

        /*
         * Variables de sesión en variables locales.
         * No cambia la lógica; solo evita llamar session() repetidamente
         * durante la preparación del modal de agregar sesión.
         */
        $id_docente = session('id_docente');
        $id_periodo = session('id_periodo');
        $id_periodo_carrera = session('id_periodo_carrera');
        $id_carrera = session('id_carrera');

        $temario = PlanTemario::findOrFail($id_temario);
        $temas = PlanTemario::temasPlaneacion($temario->id_materia, $id_unidad);
        $estrategias = PlanEstrategia::all();
        $productos = Plan_factores::with('eje')
            ->orderBy('id_eje', 'asc')
            ->get();
        $eventos = PlanEventos::all();
        $fechas_no_laborales = Planeacion::fechas_no_laborales($id_docente, $id_periodo, $id_periodo_carrera, $grupo, $temario->id_materia);
        $fechas_sesion = Planeacion::fechas_sesion($id_temario, $id_periodo, $id_carrera, $grupo);
        $fechas_sesion_directas = DB::table('plan_secuencia_didacticas')
            ->where('id_encabezado', $id_encabezado)
            ->whereNotNull('fecha_sesion')
            ->select('fecha_sesion')
            ->distinct()
            ->get();
        $sub_sesion = Planeacion::subtemas_sesion_ID($id_temario, $id_periodo, $id_carrera, $grupo, $id_unidad, $id_encabezado);
        //dd($sub_sesion);
        $even_sesion = Planeacion::eventos_sesion_ID($id_temario, $id_periodo, $id_carrera, $grupo, $id_unidad);
        $estra_sesion = Planeacion::estrategias_sesion_ID($id_temario, $id_periodo, $id_carrera, $grupo, $id_unidad);
        $prod_sesion = Planeacion::productos_sesion_ID($id_temario, $id_periodo, $id_carrera, $grupo, $id_unidad);
        $fecha_eva = Planeacion::fechas_eva($id_temario, $grupo, $plan_encabezado->id_encabezado);

        foreach ($fecha_eva as $key => $f) {
            $fecha_eval = Carbon::createFromFormat('Y-m-d', $f->fecha_evaluacion)->format('d-m-Y');
            $fecha_rev = Carbon::createFromFormat('Y-m-d', $f->fecha_revision)->format('d-m-Y');
            $fechaa_ent = Carbon::createFromFormat('Y-m-d', $f->fecha_entrega)->format('d-m-Y');

            $f['fecha_evaluacion'] = $fecha_eval;
            $f['fecha_revision'] = $fecha_rev;
            $f['fecha_entrega'] = $fechaa_ent;
        }

        foreach ($fechas_sesion as $key => $fecha) {
            foreach ($fecha as $key => $f) {
                $fechaa = Carbon::createFromFormat('Y-m-d', $f->fecha_sesion)->format('d-m-Y');
                $f['fecha_sesion'] = $fechaa;
            }
        }
        foreach ($fechas_sesion_directas as $f) {
            $f->fecha_sesion = Carbon::createFromFormat('Y-m-d', $f->fecha_sesion)->format('d-m-Y');
        }

        if ($fechas_sesion instanceof \Illuminate\Support\Collection) {
            $fechas_sesion->push($fechas_sesion_directas);
        } else {
            $fechas_sesion[] = $fechas_sesion_directas;
        }
        /*
         * Optimización segura:
         * Antes se comparaba cada subtema contra cada registro de $sub_sesion.
         * Ahora se construye un índice por descripción y se consulta con isset().
         * El resultado funcional es el mismo: marcar select=true si el subtema ya existe.
         */
        $subtemasSeleccionados = [];

        foreach ($sub_sesion as $s) {
            if (isset($s->subtema)) {
                $subtemasSeleccionados[trim($s->subtema)] = true;
            }
        }

        foreach ($temas[0]['unidades'] as $key => $value) {
            $descripcionSubtema = isset($value->descripcion) ? trim($value->descripcion) : '';
            $value['select'] = isset($subtemasSeleccionados[$descripcionSubtema]);
        }
        /*
 * IDs ya planeados para sombrear elementos en el modal.
 * Se preparan aquí para evitar consultas directas desde el Blade.
 * Se convierten a arreglo asociativo para poder usar isset() en la vista.
 */
        $idsUnidadesModal = collect($temas ?? [])
            ->map(function ($tema) {
                return isset($tema[0]->id_unidad) ? (int) $tema[0]->id_unidad : null;
            })
            ->filter()
            ->unique()
            ->values();

        $idsSubtemasYaPlaneados = [];
        $idsEventosYaPlaneados = [];
        $idsEstrategiasYaPlaneadas = [];
        $idsProductosYaPlaneados = [];

        if ($idsUnidadesModal->isNotEmpty()) {
            $idsSubtemasYaPlaneados = DB::table('plan_sub_sesion as pss')
                ->join('plan_secuencia_didacticas as psd', 'pss.id_secuencia', '=', 'psd.id_secuencia')
                ->where('psd.id_encabezado', $id_encabezado)
                ->whereIn('psd.id_unidad', $idsUnidadesModal)
                ->pluck('pss.id_subtema')
                ->map(function ($id) {
                    return (int) $id;
                })
                ->unique()
                ->values()
                ->toArray();

            $idsEventosYaPlaneados = DB::table('plan_eventos_sesion as pes')
                ->join('plan_secuencia_didacticas as psd', 'pes.id_secuencia', '=', 'psd.id_secuencia')
                ->where('psd.id_encabezado', $id_encabezado)
                ->whereIn('psd.id_unidad', $idsUnidadesModal)
                ->pluck('pes.id_evento')
                ->map(function ($id) {
                    return (int) $id;
                })
                ->unique()
                ->values()
                ->toArray();

            $idsEstrategiasYaPlaneadas = DB::table('plan_estra_sesion as pes')
                ->join('plan_secuencia_didacticas as psd', 'pes.id_secuencia', '=', 'psd.id_secuencia')
                ->where('psd.id_encabezado', $id_encabezado)
                ->whereIn('psd.id_unidad', $idsUnidadesModal)
                ->pluck('pes.id_estrategia')
                ->map(function ($id) {
                    return (int) $id;
                })
                ->unique()
                ->values()
                ->toArray();

            $idsProductosYaPlaneados = DB::table('plan_prod_sesion as pps')
                ->join('plan_secuencia_didacticas as psd', 'pps.id_secuencia', '=', 'psd.id_secuencia')
                ->where('psd.id_encabezado', $id_encabezado)
                ->whereIn('psd.id_unidad', $idsUnidadesModal)
                ->pluck('pps.id_productos')
                ->map(function ($id) {
                    return (int) $id;
                })
                ->unique()
                ->values()
                ->toArray();
        }

        $idsSubtemasYaPlaneados = array_fill_keys($idsSubtemasYaPlaneados, true);
        $idsEventosYaPlaneados = array_fill_keys($idsEventosYaPlaneados, true);
        $idsEstrategiasYaPlaneadas = array_fill_keys($idsEstrategiasYaPlaneadas, true);
        $idsProductosYaPlaneados = array_fill_keys($idsProductosYaPlaneados, true);
        $temas_doc = true;
        $subtema = $temas;
        $fecha_eva_no = $fecha_eva;
        // dd($subtema);
        return redirect()->back()->with(compact(
            'temas_doc',
            "subtema",
            "estrategias",
            "productos",
            "fechas_no_laborales",
            "eventos",
            "fechas_sesion",
            'sub_sesion',
            'even_sesion',
            'estra_sesion',
            'prod_sesion',
            'fecha_eva_no',
            'idsSubtemasYaPlaneados',
            'idsEventosYaPlaneados',
            'idsEstrategiasYaPlaneadas',
            'idsProductosYaPlaneados'
        ));
    }

    protected function store(Request $request)
    {
        //dd($request->all());
        $v = $request->validate([
            'fecha' => 'required',
            'tipoDeHora' => 'required|array',
            'id_unidad' => 'nullable',
            'subtemaSelected' => 'nullable|array|required_without:eventoSelected',
            'eventoSelected' => 'nullable|array|required_without:subtemaSelected',

            'estrategiaSelected' => 'nullable|array',
            'productoSelected' => 'nullable|array',
        ]);

        //dd("ok");

        $fechaSesion = Carbon::createFromFormat('d-m-Y', $request->fecha)->format('Y-m-d');

        $hora_teo = 0;
        $hora_prac = 0;

        foreach ($request->tipoDeHora as $tipo) {
            if ($tipo == 1) $hora_teo = 1;
            if ($tipo == 2) $hora_prac = 1;
        }

        DB::transaction(function () use ($request, $fechaSesion, $hora_teo, $hora_prac) {
            $ahora = now();

            // Crear secuencia didáctica
            $idPlnSecDidact = DB::table('plan_secuencia_didacticas')->insertGetId([
                'id_encabezado' => $request->id_encabezado,
                'horas_teoria' => $hora_teo,
                'horas_practica' => $hora_prac,
                'fecha_sesion' => $fechaSesion,
                'numero_sesion' => $request->numeroSesion,
                'id_unidad' => $request->id_unidad,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ]);

            // Guardar subtemas seleccionados
            $subtemasInsertar = [];

            foreach ($request->input('subtemaSelected', []) as $subtema) {
                $subtemasInsertar[] = [
                    'id_secuencia' => $idPlnSecDidact,
                    'id_subtema' => $subtema,
                    'created_at' => $ahora,
                    'updated_at' => $ahora,
                ];
            }

            if (!empty($subtemasInsertar)) {
                DB::table('plan_sub_sesion')->insert($subtemasInsertar);
            }

            // Guardar eventos seleccionados
            $eventosInsertar = [];

            foreach ($request->input('eventoSelected', []) as $evento) {
                $eventosInsertar[] = [
                    'id_secuencia' => $idPlnSecDidact,
                    'id_evento' => $evento,
                    'id_unidad' => $request->id_unidad,
                    'created_at' => $ahora,
                    'updated_at' => $ahora,
                ];
            }

            if (!empty($eventosInsertar)) {
                DB::table('plan_eventos_sesion')->insert($eventosInsertar);
            }

            // Guardar estrategias seleccionadas
            $estrategiasInsertar = [];

            foreach ($request->input('estrategiaSelected', []) as $estrategia) {
                $estrategiasInsertar[] = [
                    'id_secuencia' => $idPlnSecDidact,
                    'id_estrategia' => $estrategia,
                    'created_at' => $ahora,
                    'updated_at' => $ahora,
                ];
            }

            if (!empty($estrategiasInsertar)) {
                DB::table('plan_estra_sesion')->insert($estrategiasInsertar);
            }

            // Guardar productos seleccionados
            $productosInsertar = [];

            foreach ($request->input('productoSelected', []) as $producto) {
                $productosInsertar[] = [
                    'id_secuencia' => $idPlnSecDidact,
                    'id_productos' => $producto,
                    'id_unidad' => $request->id_unidad,
                    'created_at' => $ahora,
                    'updated_at' => $ahora,
                ];
            }

            if (!empty($productosInsertar)) {
                DB::table('plan_prod_sesion')->insert($productosInsertar);
            }
        });

        return redirect()->back();
    }

    protected function updatePlanea(Request $request,  $id_temario, $id_unidad, $grupo, $id_encabezado, $id_secuencia)
    {
        $row = DB::table('plan_secuencia_didacticas')
            ->where('id_secuencia', $id_secuencia)
            ->first();

        $id_unidad = $row->id_unidad;

        /*
         * Variables de sesión en variables locales.
         * No cambia la lógica; solo evita repetir llamadas a session().
         */
        $id_periodo = session('id_periodo');
        $id_carrera = session('id_carrera');

        $idsSub = PlanSubSesion::where('id_secuencia', $id_secuencia)
            ->pluck('id_subtema')
            ->toArray();

        $idsEven = PlanEventosSesion::where('id_secuencia', $id_secuencia)
            ->pluck('id_evento')
            ->toArray();

        $idsEstr = PlanEstraSesion::where('id_secuencia', $id_secuencia)
            ->pluck('id_estrategia')
            ->toArray();

        $idsProd = PlanProdSesion::where('id_secuencia', $id_secuencia)
            ->pluck('id_productos')
            ->toArray();

        $temario = PlanTemario::findOrFail($id_temario);
        $temas = PlanTemario::temasPlaneacion($temario->id_materia, $id_unidad);

        $estrategias = PlanEstrategia::all();

        $productos = Plan_factores::with('eje')
            ->orderBy('id_eje', 'asc')
            ->get();

        $eventos = PlanEventos::all();

        $sub_sesion = Planeacion::subtemas_sesion_ID(
            $id_temario,
            $id_periodo,
            $id_carrera,
            $grupo,
            $id_unidad
        );

        $even_sesion = Planeacion::eventos_sesion_ID(
            $id_temario,
            $id_periodo,
            $id_carrera,
            $grupo,
            $id_unidad
        );

        $estra_sesion = Planeacion::estrategias_sesion_ID(
            $id_temario,
            $id_periodo,
            $id_carrera,
            $grupo,
            $id_unidad
        );

        $prod_sesion = Planeacion::productos_sesion_ID(
            $id_temario,
            $id_periodo,
            $id_carrera,
            $grupo,
            $id_unidad
        );

        /*
         * Optimización segura:
         * Antes se comparaba cada subtema contra todos los subtemas de sesión.
         * Ahora se crea un índice por descripción y se consulta con isset().
         * Resultado funcional: el mismo marcado select=true.
         */
        $subtemasSeleccionados = [];

        foreach ($sub_sesion as $s) {
            if (isset($s->subtema)) {
                $subtemasSeleccionados[trim($s->subtema)] = true;
            }
        }

        foreach ($temas[0]['unidades'] as $key => $value) {
            $descripcionSubtema = isset($value->descripcion) ? trim($value->descripcion) : '';
            $value['select'] = isset($subtemasSeleccionados[$descripcionSubtema]);
        }

        $hola = true;
        $subtema = $temas;
        $hora_teo = $row->horas_teoria;
        $hora_prac = $row->horas_practica;

        return redirect()->back()->with(compact(
            'hola',
            "subtema",
            "estrategias",
            "productos",
            "eventos",
            'sub_sesion',
            'even_sesion',
            'estra_sesion',
            'prod_sesion',
            'id_unidad',
            'id_secuencia',
            'idsSub',
            'idsEven',
            'idsEstr',
            'idsProd',
            'hora_teo',
            'hora_prac'
        ));
    }
    protected function ActualizarSesion(Request $request, $id_temario, $grupo, $id_encabezado)
    {
        //dd($request->all());
        $data = $request->validate([
            'tipoDeHora'        => 'required|array',
            'subtemaSelected'   => 'nullable|array',
            'eventoSelected'    => 'nullable|array',
            'estrategiaSelected'=> 'nullable|array',
            'productoSelected'  => 'nullable|array',
        ]);

        $hora_teo = 0;
        $hora_prac = 0;

        foreach ($request->input('tipoDeHora', []) as $tipo) {
            if ($tipo == 1) $hora_teo = 1;
            if ($tipo == 2) $hora_prac = 1;
        }

        DB::transaction(function () use ($request, $hora_teo, $hora_prac) {
            $ahora = now();

            DB::table('plan_secuencia_didacticas')
                ->where('id_secuencia', $request->id_secuencia)
                ->update([
                    'horas_teoria'   => $hora_teo,
                    'horas_practica' => $hora_prac,
                    'updated_at'     => $ahora,
                ]);

            PlanSubSesion::where('id_secuencia', $request->id_secuencia)->delete();
            PlanEventosSesion::where('id_secuencia', $request->id_secuencia)->delete();
            PlanEstraSesion::where('id_secuencia', $request->id_secuencia)->delete();
            PlanProdSesion::where('id_secuencia', $request->id_secuencia)->delete();

            $subtemasInsertar = [];

            foreach ($request->input('subtemaSelected', []) as $sub) {
                $subtemasInsertar[] = [
                    'id_secuencia' => $request->id_secuencia,
                    'id_subtema'   => $sub,
                    'created_at'   => $ahora,
                    'updated_at'   => $ahora,
                ];
            }

            if (!empty($subtemasInsertar)) {
                DB::table('plan_sub_sesion')->insert($subtemasInsertar);
            }

            $eventosInsertar = [];

            foreach ($request->input('eventoSelected', []) as $ev) {
                $eventosInsertar[] = [
                    'id_secuencia' => $request->id_secuencia,
                    'id_evento'    => $ev,
                    'id_unidad'    => $request->id_unidad,
                    'created_at'   => $ahora,
                    'updated_at'   => $ahora,
                ];
            }

            if (!empty($eventosInsertar)) {
                DB::table('plan_eventos_sesion')->insert($eventosInsertar);
            }

            $estrategiasInsertar = [];

            foreach ($request->input('estrategiaSelected', []) as $es) {
                $estrategiasInsertar[] = [
                    'id_secuencia'  => $request->id_secuencia,
                    'id_estrategia' => $es,
                    'created_at'    => $ahora,
                    'updated_at'    => $ahora,
                ];
            }

            if (!empty($estrategiasInsertar)) {
                DB::table('plan_estra_sesion')->insert($estrategiasInsertar);
            }

            $productosInsertar = [];

            foreach ($request->input('productoSelected', []) as $prod) {
                $productosInsertar[] = [
                    'id_secuencia' => $request->id_secuencia,
                    'id_productos' => $prod,
                    'id_unidad'    => $request->id_unidad,
                    'created_at'   => $ahora,
                    'updated_at'   => $ahora,
                ];
            }

            if (!empty($productosInsertar)) {
                DB::table('plan_prod_sesion')->insert($productosInsertar);
            }
        });

        return redirect()->back()
            ->with('success', 'Sesión actualizada correctamente');
    }
    public function downloadPdf(Request $request, $id_temario, $grupo)
    {

        //Botón "Enviar Planeación"

        $temario = PlanTemario::findOrFail($id_temario);
        $datos_mat = PlanTemario::datos_m($temario->id_materia);
        $nombre_materiaID = $datos_mat->first()->id_materia;

        $Gcompleto = $grupo;
        $grupoID = $Gcompleto;

        $nombre_materia = $datos_mat->first()->nombre;
        $nombre_materiaOK = utf8_decode(str_replace(' ', '_', $nombre_materia));
        $fileName = preg_replace('/[^\x20-\x7E]/', '', 'planeacion_didactica_' . $nombre_materiaOK . '.pdf');
        $encabezado = PlanEncabezado::where('id_encabezado', $request->id_encabezado)->first();
        //dd($encabezado);

        DB::table('pdfs')->updateOrInsert(
            [
                'id_materia' => $nombre_materiaID,
                'id_grupo' => $grupoID,
            ],
            [
                'file_name' => $fileName,
                'file_path' => 'pdfs/' . $fileName,
                'id_estado' => 1, // Estado "Enviado"
                'created_at' => now(),
                'updated_at' => now(),
                'id_plan_encabezado' => (int)$encabezado->id_encabezado
            ]
        );

        return back()->with('success', 'PDF registrado correctamente');
    }
    public function getCellHeight($pdf, $width, $text)
    {
        $lineHeight = 10;
        $modifiedText = preg_replace('/\S/', 'm', $text);
        $modifiedTextWidth = $pdf->GetStringWidth($modifiedText);
        $textWidth = $pdf->GetStringWidth($text);

        $altura = ($modifiedTextWidth + $textWidth)/2.3;

        $lineCount = ceil($altura / $width);
        return $lineHeight * $lineCount;
    }
    public function getCellHeightSistemaEva($pdf, $width, $text)
    {
        $lineHeight = 10;
        $pdf->addPage();
        $yInicial = $pdf->GetY();
        //dd("ok".$width."-".$lineHeight."-".$text);
        //dd($yInicial);
        $pdf->MultiCell($width,$lineHeight, $text,1,  'L');
        $yFinal = $pdf->GetY();
        return $yFinal - $yInicial;
    }
    private function textoPdf($texto)
    {
        $texto = (string) $texto;

        // Normalizar saltos de línea y espacios especiales
        $texto = str_replace(["\r\n", "\r", "\t", "\xc2\xa0"], ' ', $texto);

        // Reemplazar viñetas y símbolos comunes que FPDF no imprime bien
        $texto = str_replace(
            [
                '•', '●', '▪', '◦', '‣',
                '–', '—',
                '“', '”',
                '‘', '’',
                '…'
            ],
            [
                '-', '-', '-', '-', '-',
                '-', '-',
                '"', '"',
                "'", "'",
                '...'
            ],
            $texto
        );

        // Quitar espacios repetidos
        $texto = preg_replace('/[ ]+/', ' ', $texto);

        // Convertir a ISO-8859-1 para FPDF
        return iconv('UTF-8', 'ISO-8859-1//TRANSLIT//IGNORE', trim($texto));
    }

    public function generatePdf(Request $request, $id_temario, $grupo)
    {
        //dd($request->all());
        //dd(session('id_carrera'));

        $encabezado = PlanEncabezado::where('id_encabezado', $request->id_encabezado = $request->id_encabezado ?? $grupo)->first();
        $grupo = $encabezado->grupo;
        $id_temario = $encabezado->id_temario;
        //dd($encabezado, $grupo, $id_temario);
        //id_periodo y id_carrera son los mismos para el jefe y para los docentes

        if (!is_int($idPeriodoCarrera = session('id_periodo_carrera')))
            $idPeriodoCarrera = $idPeriodoCarrera[0]->id_periodo_carrera;

        $Gcompleto = $grupo;
        $grupoSRT = substr($grupo, 2, 1);
        $indice = PlanIndices::where('id_temario', $id_temario)
            ->where('grupo', $grupoSRT)
            ->first();
        $temario = PlanTemario::findOrFail($id_temario);
        $datos_mat = PlanTemario::datos_m($temario->id_materia);
        $unidades = PlanTemario::temas($temario->id_unidad);
        //dd($encabezado->id_personal, session('id_periodo'), $idPeriodoCarrera, $grupo, $temario->id_materia);
        $fechas_no_laborales = Planeacion::fechas_no_laborales($encabezado->id_personal, session('id_periodo'), $idPeriodoCarrera, $grupo, $temario->id_materia);
        //dd(session('id_carrera')); //AQUI
        $nombre_carrera = GnralMaterias::join("gnral_reticulas", "gnral_materias.id_reticula", "gnral_reticulas.id_reticula")
            ->join("gnral_carreras", "gnral_reticulas.id_carrera", "gnral_carreras.id_carrera")
            ->where("gnral_materias.id_materia", $temario->id_materia)
            ->select("gnral_carreras.nombre")
            ->first();
        $vista_docente = GnralMaterias::vista_docentes($encabezado->id_personal, session('id_periodo'));
        //dd($vista_docente);
        $datos_materia_docente = Planeacion::datos_mat_docente($id_temario, session('id_periodo'), session('id_carrera'), $encabezado->id_personal, $grupo);
        //dd($datos_materia_docente);
        $planEncabezado = PlanEncabezado::firstOrCreate(
            ['id_personal' => $encabezado->id_personal, 'id_periodo' => session('id_periodo'), 'id_temario' => $temario->id_temario, 'grupo' => $grupo],
            ['id_carrera' => session('id_carrera')]
        );
        //dd($encabezado->id_encabezado);
        $sesion = Planeacion::actividades_sesion2($id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        $fechas_sesion = Planeacion::fechas_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        $productos_sesion = Planeacion::productos_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        $subtemas_sesion = Planeacion::subtemas_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        $eventos_sesion = Planeacion:: eventos_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        $estrategias_sesion = Planeacion::estrategias_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        $fecha_eva = Planeacion::fechas_eva($id_temario, $grupo, $encabezado->id_encabezado );
        $contenido = Planeacion::contenidoTabla($id_temario, $grupo);
        $pp = Planeacion::proyectoPractica($id_temario, $grupo, $encabezado->id_encabezado);
        $plan_encabezado = $planEncabezado->id_encabezado;
        $unidades = Planeacion::getUnidadesWithSesiones($id_temario, $grupo, $plan_encabezado);

        $horasPorUnidad = PlanSecuenciaDidactica::query()
            ->join('plan_encabezado as pe', 'plan_secuencia_didacticas.id_encabezado', '=', 'pe.id_encabezado')
            ->join('plan_temarios as pt', 'pe.id_temario', '=', 'pt.id_temario')
            ->join('gnral_materias as gm', 'pt.id_materia', '=', 'gm.id_materia')
            ->leftJoin('plan_unidades as pu', 'plan_secuencia_didacticas.id_unidad', '=', 'pu.id_unidad')
            ->where('pe.id_periodo', session('id_periodo'))
            ->where('pe.id_encabezado', $plan_encabezado)
            ->selectRaw('
        pu.id_unidad,
        gm.nombre AS materia,
        pu.nombre AS unidad,
        SUM(plan_secuencia_didacticas.horas_teoria) AS total_teoria,
        SUM(plan_secuencia_didacticas.horas_practica) AS total_practica
    ')
            ->groupBy('gm.id_materia', 'pu.id_unidad', 'gm.nombre', 'pu.nombre')
            ->orderBy('gm.nombre')
            ->orderBy('pu.numero')
            ->get()
            ->map(function ($item) {
                return [
                    'id_unidad' => $item->id_unidad,
                    'materia' => $item->materia,
                    'unidad' => $item->unidad,
                    'total_teoria' => $item->total_teoria,
                    'total_practica' => $item->total_practica,
                ];
            });

        $pdf_encabezado = \App\Models\Pdf::where('id_plan_encabezado', $plan_encabezado)->first();
        //dd($pdf_encabezado);
        $fecha_entrega_planeacion = $pdf_encabezado->created_at->format('d-m-Y');

        //dd($horasPorUnidad);

        $descripcion = DiscapacidadDescripcion::where('id_temario', $id_temario)
            ->where('grupo', $grupo = substr($grupo, 2, 1))
            ->first();
        $descripciondiagnostico = PlanResDiagnostico::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->where('id_encabezado', $plan_encabezado)
            ->first();
        $periodo = session('id_periodo');
        $result = Planeacion::obtenerEstadisticas($periodo, $temario, $grupo);
        $Nmateria = $datos_materia_docente[0]->materia;
        $fecha_actual = date('d/m/Y');
        $primeraF = $fechas_no_laborales->first();
        $ultimaF = $fechas_no_laborales->last();
        $ejes = Plan_ejes::all();
        $carreras = DB::table('gnral_carreras as c')
            ->join('gnral_jefes_periodos as jp', 'jp.id_carrera', '=', 'c.id_carrera')
            ->join('gnral_periodos as p', 'jp.id_periodo', '=', 'p.id_periodo')
            ->join('plan_temarios as t', 't.id_temario', '=', DB::raw($temario->id_temario))
            ->join('gnral_personales as pr', 'pr.id_personal', '=', 'jp.id_personal')
            ->select('c.nombre', 'jp.id_personal', 'pr.id_personal', 'pr.nombre')
            ->where('p.id_periodo', '=', $periodo)
            ->where('c.id_carrera', '=', session('id_carrera'))
            ->groupBy('c.nombre', 'jp.id_personal', 'pr.id_personal', 'pr.nombre')
            ->get();
        $ancho = 297;
        $alto = 250;
        $pdfTMP = new FPDF('L', 'mm', array($ancho, $alto));
        $pdfTMP->AddPage();
        $pdfTMP->SetFont('Arial', 'B', 10);

        $pdf = new PlaneacionDidacticaPdf('L', 'mm', array($ancho, $alto));
        $pdf->SetAutoPageBreak(true, 15);
        $pdf->AddPage();
        $pdf->Image(public_path('img/img_1.png'), 120, 2, 60, 30);
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetXY($pdf->GetX() + 5, $pdf->GetY() + 25);
        $pdf->Cell(0, 10, utf8_decode('TECNOLÓGICO DE ESTUDIOS SUPERIORES DE VALLE DE BRAVO'), 0, 1, 'C');
        $pdf->Ln(2);
        $pdf->SetFillColor(211, 211, 211);
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, utf8_decode('PLANEACIÓN DIDÁCTICA'), 1, 1, 'C', true);
        $pdf->SetFont('Arial', '', 10);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(50, 10, utf8_decode('Programa de estudio:'), 1, 0, 'L', true);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(227, 10, utf8_decode($nombre_carrera->nombre), 1);
        $pdf->Ln();
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(50, 10, utf8_decode('Periodo:'), 1, 0, 'L', true);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(90, 10, utf8_decode($vista_docente->periodo), 1);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(20, 10, 'Grupo:', 1, 0, 'L', true);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(117, 10, $grupo, 1);
        $pdf->Ln();
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(50, 10, 'Asignatura:', 1, 0, 'L', true);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(227, 10, utf8_decode($Nmateria), 1);
        $pdf->Ln();
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(50, 10, 'Nombre del docente:', 1, 0, 'L', true);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(227, 10, utf8_decode($vista_docente->nombre), 1);
        $pdf->Ln();
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(277, 10, utf8_decode('Competencia específica de la asignatura:'), 1, 0, 'C', true);
        $pdf->Ln();
        $pdf->SetFont('Arial', '', 10);
        $competencia = preg_replace('/[^\x00-\x7F]/', '', $datos_mat[0]->competencia_d);
        $pdf->MultiCell(277, 10, utf8_decode($competencia), 1, 'C');
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetFillColor(211, 211, 211);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetFillColor(211, 211, 211);
        $pdf->MultiCell(60, 8, utf8_decode("Número de sesiones\nde la asignatura:"), 1, 'L', true);
        $pdf->SetXY($pdf->GetX() + 60, $pdf->GetY() - 16);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(20, 16, count($fechas_no_laborales), 1, 0, 'C');
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetXY($pdf->GetX(), $pdf->GetY() - 0);
        $pdf->MultiCell(50, 8, utf8_decode("Fecha de inicio de la\nprimera sesión de clases:"), 1, 'L', true);
        $pdf->SetXY($pdf->GetX() + 130, $pdf->GetY() - 16);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(30, 16, $primeraF, 1, 1, 'C');
        $pdf->SetXY($pdf->GetX(), $pdf->GetY() - 0);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetXY($pdf->GetX() + 160, $pdf->GetY() - 16);
        $pdf->MultiCell(70, 8, utf8_decode("Fecha de término de\nla última sesión de clases:"), 1, 0, 'L', true);
        $pdf->SetFont('Arial', '', 10);
        $pdf->SetXY($pdf->GetX() + 230, $pdf->GetY() - 16);
        $pdf->Cell(47, 16, $ultimaF, 1, 1, 'C');
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->MultiCell(50, 8, utf8_decode("Fecha de entrega\nde planeación\ndidáctica:"), 1, 0, 'L', true);
        $pdf->SetXY($pdf->GetX() + 50, $pdf->GetY() - 24);
        $pdf->Cell(60, 17, $fecha_entrega_planeacion, 1, 0, 'C');
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(50, 17, 'Firma del docente:', 1, 0, 'L', true);
        $pdf->Cell(117, 17, '', 1);
        $pdf->Ln();
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->MultiCell(50, 5, utf8_decode("Firma de\nautorización de\nplaneación\ndidáctica por la\nJefatura:"), 1, 0, 'L', true);
        $pdf->SetXY($pdf->GetX() + 50, $pdf->GetY() - 25);
        $pdf->Cell(60, 25, '', 1);
        $pdf->Ln();
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetXY($pdf->GetX() + 110, $pdf->GetY() - 25);
        $pdf->Cell(50, 25, utf8_decode('Sello de la Jefatura:'), 1, 0, 'L', true);
        $pdf->Cell(117, 25, '', 1);
        $pdf->SetY(179);
        $pdf->SetFont('Arial', '', 8);
        $pdf->AddPage();
        $pdf->Image(public_path('img/img_1.png'), 120, 2, 60, 30);
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetXY($pdf->GetX() + 5, $pdf->GetY() + 25);
        $pdf->Cell(0, 10, utf8_decode('TECNOLÓGICO DE ESTUDIOS SUPERIORES DE VALLE DE BRAVO'), 0, 1, 'C');
        $pdf->Ln(2);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 10, utf8_decode('ANÁLISIS DEL CONTEXTO'), 1, 1, 'C', true);
        $pdf->Cell(50, 7, 'Numero de estudiantes:', 1, 0, 'L', true);
        $pdf->Cell(65, 7, $result->total_alumnos, 1);
        $pdf->Cell(47.5, 7, 'Hombres:', 1, 0, 'L', true);
        $pdf->Cell(50, 7, $result->estudiantes_hombres, 1);
        $pdf->Cell(38, 7, utf8_decode('Mujeres:'), 1, 1, 'L', true);
        $pdf->SetXY($pdf->GetX() + 250.5, $pdf->GetY() - 7);
        $pdf->Cell(26.5, 7, $result->estudiantes_mujeres, 1);
        $pdf->Ln();
        $pdf->SetFont('Arial', 'B', 10);
        $cellWidth = 162;
        $lineHeight = 15;

        if ($indice !== null && !empty($indice->desc_indice)) {
            $text = utf8_decode($indice->desc_indice);
        } else {
            $text = "";
        }

        $textWidth = $pdf->GetStringWidth($text);
        if ($textWidth > $cellWidth) {
            $numberOfLines = ceil($textWidth / $cellWidth);
        } else {
            $numberOfLines = 1;
        }
        $dynamicHeight = $lineHeight * $numberOfLines;
        $value_y = $pdf->GetY();
        $value_x = $pdf->GetX();
        $pdf->SetX(125);
        $pdf->MultiCell($cellWidth, 6, $text, 1,  'L');
        $value_y2 = $pdf->GetY() - $value_y;
        $pdf->SetXY(10,$value_y);

        $pdf->Cell(115, $value_y2, utf8_decode('Índices de aprovechamiento de asignaturas por grupo:'), 1, 1, 'L', true);
        //dd($value_y);
        $pdf->SetXY(10,$value_y+$value_y2);
        //$pdf->Ln(50);

        $pdf->Cell(115, 10, utf8_decode('Número de estudiantes en curso de repetición:'), 1, 0, 'L', true);

        $pdf->Cell(35, 10, $result->estudiantes_repeticion, 1, 1, 'L');
        $pdf->SetXY($pdf->GetX() + 150, $pdf->GetY() - 10);
        $pdf->Cell(90, 10, utf8_decode('Número de estudiantes en curso especial:'), 1, 0, 'L', true);
        $pdf->Cell(37, 10, $result->estudiantes_especial, 1, 1, 'L');
        $descripcion_dis = $descripcion ? utf8_decode($descripcion->descripcion) : '';

        $ancho = 77;
        $altura_linea = 10;
        $lineas = explode("\n", wordwrap($descripcion_dis, $ancho, "\n", true));
        $num_lineas = count($lineas);
        $altura_total = $num_lineas * $altura_linea;
        $pdf->Cell(115, $altura_total, utf8_decode('Número de estudiantes con discapacidad:'), 1, 0, 'L', true);
        $pdf->Cell(35, $altura_total, $result->estudiantes_discapacidad, 1, 1, 'L');
        $pdf->SetXY($pdf->GetX() + 150, $pdf->GetY() - $altura_total);
        $pdf->Cell(50, $altura_total, utf8_decode('Tipo de discapacidad:'), 1, 0, 'L', true);
        //$descripcion_dis = utf8_decode($descripcion->descripcion);
        $descripcion_dis = $descripcion ? utf8_decode($descripcion->descripcion) : '';

        $pdf->MultiCell($ancho, $altura_linea, $descripcion_dis, 1, 'L');
        $pdf->SetXY($pdf->GetX(), $pdf->GetY());
        $descripcion_diagnostico = $descripciondiagnostico ? utf8_decode($descripciondiagnostico->descripcion) : '';

        $anchoTitulo = 115;
        $anchoDescripcion = 162;
        $altura_lineaD = 6;
        $nb = $pdf->GetStringWidth($descripcion_diagnostico) / $anchoDescripcion;
        $altura_totalD = ceil($nb) * $altura_lineaD;

        $anchoTitulo = 115;
        $anchoDescripcion = 162;

        $y = $pdf->GetY();
        $pdf->SetX(125);
        $pdf->SetFont('Arial', '', 10);
        $pdf->SetFillColor(255, 255, 255);
        $pdf->MultiCell($anchoDescripcion, 7, $descripcion_diagnostico, 1, 'L', false);

        $y2 = $pdf->GetY()-$y;
        $pdf->setXY(10,$y);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetFillColor(211, 211, 211);
        $pdf->Cell($anchoTitulo, $y2, utf8_decode('Resultados y análisis de la evaluación diagnóstica:'), 1, 0, 'L', true);






        $pdf->AddPage();
        $pdf->Image(public_path('img/img_1.png'), 120, 2, 60, 30);
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetXY($pdf->GetX() + 5, $pdf->GetY() + 25);
        $pdf->Cell(0, 10, utf8_decode('TECNOLÓGICO DE ESTUDIOS SUPERIORES DE VALLE DE BRAVO'), 0, 1, 'C');
        $pdf->Ln(2);
        $pdf->SetFillColor(211, 211, 211);
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, utf8_decode('SECUENCIA DE CONTROL ADMINISTRATIVO'), 1, 1, 'C', true);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(90, 30, 'Tema (Unidades):', 1, 0, 'C', true);
        $pdf->Cell(0, 10, utf8_decode('Fechas (día/mes/año):'), 1, 1, 'C', true);
        $pdf->SetXY($pdf->GetX() - 207, $pdf->GetY());
        $pdf->Cell(40, 20, utf8_decode('Evaluación:'), 1, 0, 'C', true);
        $pdf->MultiCell(70, 10, utf8_decode("Realimentación de la\nevaluación a los estudiantes:"), 1, 'C', true);
        $pdf->SetXY($pdf->GetX() + 200, $pdf->GetY() - 20);
        $pdf->MultiCell(77, 10, utf8_decode("Registro de calificaciones al\nSistema de Gestión Institucional:"), 1, 'C', true);

        //dd($fecha_eva);
        foreach ($fecha_eva as $evaluaciones) {
            //foreach ($adminis as $evaluaciones) {
            $anchoNombre = 90;
            $altura_lineaN = 10;
            $nombre = utf8_decode($evaluaciones->nombre);
            $nombre = str_replace("\r\n", ' ', $nombre);
            $nbN = $pdf->GetStringWidth($nombre) / $anchoNombre;
            $lineasN = $this->getCellHeight($pdf, $anchoNombre, $nombre);
            $pdf->MultiCell($anchoNombre, $altura_lineaN, $nombre , 1, 'C');
            $altura_totalN =  $lineasN;
            $pdf->SetXY($pdf->GetX() - 207, $pdf->GetY() - $altura_totalN);
            $anchoCelda1 = 40;
            $anchoCelda2 = 70;
            $anchoCelda3 = 77;
            $pdf->Cell($anchoCelda1, $altura_totalN, utf8_decode($evaluaciones->fecha_evaluacion), 1, 0, 'C');
            $pdf->Cell($anchoCelda2, $altura_totalN, utf8_decode($evaluaciones->fecha_revision), 1, 0, 'C');
            $pdf->Cell($anchoCelda3, $altura_totalN, utf8_decode($evaluaciones->fecha_entrega), 1, 0, 'C');
            $pdf->Ln();

        }
        //dd($unidades);
        foreach ($unidades as $unidade) {

            $totalHorasTeoria = 0;
            $totalHorasPractica = 0;

            foreach ($horasPorUnidad as $un) {
                if ($un['id_unidad'] == $unidade->id_unidad) {
                    $totalHorasTeoria = $un['total_teoria'] ?? 0;
                    $totalHorasPractica = $un['total_practica'] ?? 0;
                    break;
                }
            }

            /*
             * Número real de sesiones planeadas.
             * No se calcula sumando teoría + práctica, porque una misma sesión
             * puede ser teórica y práctica al mismo tiempo.
             */
            $numeroSesiones = collect($unidade->sesiones ?? [])
                ->pluck('fecha_sesion')
                ->filter()
                ->unique()
                ->count();

            /*
             * En el PDF se imprimen dos filas adicionales:
             * 1. Evaluación / entrega de evidencias.
             * 2. Realimentación.
             */
            if (!empty($unidade->fecha_evaluacion)) {
                $numeroSesiones += 2;
            }
            //$totalHorasTeoria = $unidade->sesiones->sum('horas_teoria');
            //$totalHorasPractica = $unidade->sesiones->sum('horas_practica');

            $pdf->AddPage();
            $pdf->Image(public_path('img/img_1.png'), 120, 2, 60, 30);
            $pdf->SetFont('Arial', 'B', 8);
            $pdf->SetXY($pdf->GetX() + 5, $pdf->GetY() + 25);
            $pdf->Cell(0, 10, utf8_decode('TECNOLÓGICO DE ESTUDIOS SUPERIORES DE VALLE DE BRAVO'), 0, 1, 'C');
            $pdf->Ln(2);
            $pdf->SetFillColor(211, 211, 211);
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(0, 10, utf8_decode('SECUENCIA DIDÁCTICA'), 1, 1, 'C', true);
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->MultiCell(20, 10, "Unidad", 1, 'C', true);
            $pdf->SetXY($pdf->GetX() - 277, $pdf->GetY() - 10);
            $pdf->MultiCell(30, 10, $unidade->numero, 1, 'C');
            $pdf->SetXY($pdf->GetX() - 247, $pdf->GetY() - 10);
            $pdf->MultiCell(30, 10, 'Tema:', 1, 'C', true);
            $pdf->SetXY($pdf->GetX() - 217, $pdf->GetY() - 10);
            $pdf->MultiCell(197, 10, utf8_decode($unidade->nombre), 1, 'C');
            $pdf->SetXY($pdf->GetX(), $pdf->GetY());
            $pdf->Cell(50, 10, 'Numero de sesiones', 1, 0, 'C', true);
            $pdf->Cell(30, 10, $numeroSesiones, 1, 0, 'C');
            $pdf->Cell(60, 10, utf8_decode('Total sesiones teoría'), 1, 0, 'C', true);
            $pdf->Cell(38.5, 10, $totalHorasTeoria, 1, 0, 'C');
            $pdf->Cell(60, 10, utf8_decode('Total sesiones práctica'), 1, 0, 'C', true);
            $pdf->Cell(38.5, 10, $totalHorasPractica, 1, 1, 'C');
            $pdf->SetXY($pdf->GetX(), $pdf->GetY());
            $comptenciaS = utf8_decode($unidade->competencia);
            $comptenciaS = str_replace("\r\n", ' ', $comptenciaS);
            $anchoC = 197;
            $altura_linea = 6;
            $lineas = explode("\n", wordwrap($comptenciaS, 80, "\n", true));
            $num_lineasC = count($lineas);
            $altura_totalC = $num_lineasC * $altura_linea;
            $pdf->MultiCell(80, $altura_totalC / 2, utf8_decode("Competencia específica de la\nunidad:"), 1, 'C', true);
            $pdf->SetXY($pdf->GetX() + 80, $pdf->GetY() - $altura_totalC);
            $pdf->MultiCell($anchoC, $altura_linea, $comptenciaS, 1, 'L');
            $productos = [];
            foreach ($unidade->sesiones as $sesion) {
                $productos[] = utf8_decode($sesion->producto_descripcion);
            }
            $productos_unicos = array_unique($productos);
            $productosTexto = "- " . implode("\n- ", $productos_unicos);
            $anchoT = 80;
            $anchoP = 197;
            $altura_lineaP = 5;
            $titulo = utf8_decode("Producto y/o aprendizaje esperado\nde la unidad:");
            $pdf->SetFont('Arial', 'B', 10);
            $lineas_titulo = explode("\n", wordwrap($titulo, 80, "\n", true));
            $num_lineasT = count($lineas_titulo);
            $altura_totalT = $num_lineasT * $altura_lineaP;
            $pdf->SetFont('Arial', '', 10);
            $lineas_productos = explode("\n", wordwrap($productosTexto, 80, "\n", true));
            $num_lineasP = count($lineas_productos);
            $altura_totalP = $num_lineasP * $altura_lineaP;
            $altura_maxima = max($altura_totalT, $altura_totalP);
            $posX = $pdf->GetX();
            $posY = $pdf->GetY();
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->MultiCell($anchoT, $altura_maxima / $num_lineasT, $titulo, 1, 'C', true);
            $pdf->SetXY($posX + $anchoT, $posY);
            $pdf->SetFont('Arial', '', 10);
            $pdf->MultiCell($anchoP, $altura_maxima / $num_lineasP, $productosTexto, 1, 'L');
            $pdf->MultiCell(20, 5, utf8_decode("No.\nde\nsesión:"), 1, 'C', true);
            $pdf->SetXY($pdf->GetX() - 277, $pdf->GetY() - 15);
            $pdf->Cell(30, 15, utf8_decode("Fecha:"), 1, 0, 'C', true);
            $pdf->SetXY($pdf->GetX() - 297, $pdf->GetY());
            $pdf->Cell(80, 15, utf8_decode("Subtema/Evento y/o práctica"), 1, 0, 'C', true);
            $pdf->SetXY($pdf->GetX() - 297, $pdf->GetY());
            $pdf->Cell(147, 15, utf8_decode("Estrategia(s) de instrucción:"), 1, 0, 'C', true);
            $pdf->Ln();
            $contador = 1;
            $fechas_subtemas_eventos = [];

            /*
             * Ordenar sesiones por fecha antes de agruparlas.
             * Esto evita que en el PDF aparezcan fechas desordenadas.
             */
            $sesionesOrdenadas = collect($unidade->sesiones ?? [])
                ->sortBy(function ($sesion) {
                    return ($sesion->fecha_sesion ?? '9999-12-31') . '-' . str_pad($sesion->id_secuencia ?? 0, 10, '0', STR_PAD_LEFT);
                })
                ->values();

            foreach ($sesionesOrdenadas as $sesion) {
                $fecha = $sesion->fecha_sesion;

                if (!isset($fechas_subtemas_eventos[$fecha])) {
                    $fechas_subtemas_eventos[$fecha] = [
                        'subtemas_eventos' => [],
                        'estrategias' => [],
                        'contador' => $contador
                    ];
                    $contador++;
                }
                // Combinar subtema y evento en la misma estructura
                $descripcion = $sesion->subtema_descripcion ?? $sesion->evento_descripcion ?? 'Sin descripción';
                if (!in_array($descripcion, $fechas_subtemas_eventos[$fecha]['subtemas_eventos'])) {
                    $fechas_subtemas_eventos[$fecha]['subtemas_eventos'][] = $descripcion;
                }
                if (!in_array($sesion->estrategias, $fechas_subtemas_eventos[$fecha]['estrategias'])) {
                    $fechas_subtemas_eventos[$fecha]['estrategias'][] = $sesion->estrategias;
                }
            }


            foreach ($fechas_subtemas_eventos as $fecha => $data) {
                $subtemas_eventos_concat = implode("\n", $data['subtemas_eventos']);
                $estrategiasRN = implode("\n", $data['estrategias']);
                $estrategias_concat = str_replace("\r\n", ' ', $estrategiasRN);
                $subtemas_eventos_concat = str_replace("\n", ' ', $subtemas_eventos_concat);
                $subtema_evento_altura = $this->getCellHeight($pdf, 80, utf8_decode($subtemas_eventos_concat));
                $estrategia_altura = $this->getCellHeight($pdf, 147, utf8_decode($estrategias_concat));
                $altura_fila = (max($subtema_evento_altura, $estrategia_altura, 5)/10)*7;
                $pdf->Cell(20, $altura_fila, $data['contador'], 1, 0, 'C');
                $pdf->Cell(30, $altura_fila, utf8_decode($fecha), 1, 0, 'C');
                $x_subtemas = $pdf->GetX();
                $y_subtemas = $pdf->GetY();

                $pdf->MultiCell(80, 7, utf8_decode($subtemas_eventos_concat), 0, 'L');
                $pdf->SetXY($x_subtemas + 80, $y_subtemas);
                $pdf->MultiCell(147, 7, utf8_decode($estrategias_concat), 0, 'J');
                $pdf->SetY($y_subtemas + $altura_fila);
                $pdf->Rect($x_subtemas,$y_subtemas,80,$altura_fila);
                $pdf->Rect($x_subtemas+80,$y_subtemas,147,$altura_fila);
            }

            //dd($unidade);

            if (!empty($unidade->fecha_evaluacion)) {
                $texto = "Examen\nEvaluación de actividades\nEntrega de Evidencias";
                $lineas = explode("\n", $texto);
                $num_lineas = count($lineas);
                $altura_celda = $num_lineas * 5;

                $pdf->Cell(20, $altura_celda, $contador, 1, 0, 'C');
                $pdf->MultiCell(30, $altura_celda, utf8_decode($unidade->fecha_evaluacion), 1, 'C');
                $pdf->SetXY($pdf->GetX() - 247, $pdf->GetY() - $altura_celda);
                $pdf->SetFont('Arial', 'B', 10);
                $pdf->MultiCell(227, $altura_celda / $num_lineas, utf8_decode($texto), 1, 'C');

                $contadorExtr = $contador + 1;
                $pdf->SetFont('Arial', '', 10);
                $pdf->Cell(20, $altura_celda, $contadorExtr, 1, 0, 'C');
                $pdf->MultiCell(30, $altura_celda, utf8_decode($unidade->fecha_revision), 1, 'C');
                $pdf->SetXY($pdf->GetX() - 247, $pdf->GetY() - $altura_celda);
                $pdf->SetFont('Arial', 'B', 10);
                $pdf->MultiCell(227, $altura_celda, utf8_decode("Realimentación"), 1, 'C');
                $contador++;
            }


        }

        $pdf->AddPage();
        $pdf->Image(public_path('img/img_1.png'), 120, 2, 60, 15);
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetXY($pdf->GetX() + 5, $pdf->GetY() + 10);
        $pdf->Cell(0, 10, utf8_decode('TECNOLÓGICO DE ESTUDIOS SUPERIORES DE VALLE DE BRAVO'), 0, 1, 'C');
        $pdf->Ln(2);
        $pdf->SetFillColor(211, 211, 211);
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, utf8_decode('CRITERIOS DE EVALUACIÓN'), 1, 1, 'C', true);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(35, 10, utf8_decode(''), 1, 0, 'C', true);
        $pdf->Cell(242, 10, utf8_decode('Ejes'), 1, 0, 'C', true);
        $pdf->Ln();
        $anchoCeldaUnidad = 35;
        $anchoCeldaEje = 60.5;
        $alturaLineaEje = 10;
        $id_encabezado = $planEncabezado->id_encabezado;
        $unidadesA = [];
        $unidadID = [];
        $factoresA = [];
        $anchoCelda = 35;
        $alturaLinea = 4;
        $pdf->Cell($anchoCeldaUnidad, 10, utf8_decode('Unidad:'), 1, 0, 'C', true);
        foreach ($ejes as $eje) {
            $pdf->Cell($anchoCeldaEje, $alturaLineaEje, utf8_decode($eje->descripcion), 1, 0, 'C', true);
        }
        $pdf->Ln();
        foreach ($unidades as $unidad) {
            $unidadesA[] = $unidad->numero . '. ' . $unidad->nombre;
            $unidadID[] = $unidad->id_unidad;
        }
        foreach ($unidadID as $id_unidad) {
            $factoresA[$id_unidad] = plan_sistema_evaluacion::getFactoresPonderacionByEncabezadoYUnidad($id_encabezado, $id_unidad);
        }

        //dd($factoresA);


        foreach ($unidadesA as $index => $unidad) {

            $pdf->SetFillColor(211, 211, 211);

            $factores = $factoresA[$unidadID[$index]];

            $factoresPorEjes = [];

            foreach ($factores as $factor) {
                $factoresPorEjes[$factor->id_eje][] = $factor;
            }
            $pdf->SetFont('Arial', '', 10);

            $pdfTMP->SetFont('Arial', '', 10);
            //$pdf->Ln();
            $maxFactores = 0;
            foreach ($ejes as $eje) {
                if (isset($factoresPorEjes[$eje->id])) {
                    $maxFactores = max($maxFactores, count($factoresPorEjes[$eje->id]));
                }
            }
            $textos = [];
            for ($i = 0; $i < $maxFactores; $i++) {
                foreach ($ejes as $eje) {
                    if (isset($factoresPorEjes[$eje->id]) && isset($factoresPorEjes[$eje->id][$i])) {

                        $factor = $factoresPorEjes[$eje->id][$i];
                        $desc_factor=utf8_decode($factor->desc_factor . ' (' . $factor->ponderacion . '%)');
                        $textos[$factor->descripcion]= ($textos[$factor->descripcion]??'').$desc_factor."\n";
                        //$pdf->Cell($anchoCeldaEje, $alturaLineaEje, utf8_decode($factor->desc_factor . ' (' . $factor->ponderacion . '%)'), 1, 0, 'C');

                    }
                }
                //  $pdf->Cell(0, $alturaLineaEje, '', 0, 1, 'C', true);
            }

            $textos= array_map(fn($value)=>rtrim($value), $textos); //marca error en fn pero si funciona jajaja
            $textos ["unidad"]= utf8_decode($unidad);
            //if($index==3)
            //    dd($textos);
            $maxHeight = array_reduce(array_keys($textos), function ($carry, $key) use ($textos, $pdfTMP, $anchoCeldaEje) {
                return ($this->getCellHeightSistemaEva($pdfTMP, $key == "unidad" ? 35 : $anchoCeldaEje, $textos[$key]) >
                    $this->getCellHeightSistemaEva($pdfTMP, $carry == "unidad" ? 35 : $anchoCeldaEje, $textos[$carry] ?? ''))
                    ? $key
                    : $carry;
            }, array_key_first($textos));
            $keyMax=$maxHeight;
            $maxHeight=($this->getCellHeightSistemaEva($pdfTMP,$maxHeight=="unidad"?35:$anchoCeldaEje,$textos[$maxHeight]));

            if($pdf->GetY() + $maxHeight>220) {
                $pdf->AddPage();
            }
            //dd($maxHeight);


            $pdf->Rect($pdf->GetX(), $pdf->GetY(), 35, $maxHeight,'DF');
            //$pdf->SetXY($pdf->GetX() - 35, $pdf->GetY() - 30);
            $yTMP=$pdf->GetY();

            $pdf->MultiCell(35, 10, utf8_decode($unidad), 0, 'L',  true);
            $pdf->SetXY($pdf->GetX() + 35, $yTMP - $maxHeight);
            //$yTMP=$pdf->GetY();

            $setPosition=$pdf->GetX();
            $pdf->SetFillColor(255, 255, 255);

            foreach ($ejes as $eje) {
                $pdf->SetXY($setPosition, $yTMP);
                $pdf->Rect($pdf->GetX(), $pdf->GetY(), $anchoCeldaEje, $maxHeight,'DF');
                $pdf->MultiCell($anchoCeldaEje, $alturaLineaEje, $textos[$eje->descripcion]??"", 0, 0, 'L');
                $setPosition=$setPosition+$anchoCeldaEje;

            }

            //$pdf->SetXY($pdf->GetX() + 35, $pdf->GetY());
            $pdf->setXY(10,$yTMP+$maxHeight);

            //$pdf->Ln();

        }

        $pdf->SetFont('Arial', 'B', 12);
        $pdf->MultiCell(0, 5, utf8_decode("Nota: En caso de encontrar cualquiera de las actividades plagiadas o falsificadas el estudiante perderá el derecho de\nevaluación de todos los ejes."), 1, 'C');
        $pdf->MultiCell(30, 8, utf8_decode("Adaptación\ncurricular:"), 1, 'C', true);
        $pdf->SetXY($pdf->GetX() + 30, $pdf->GetY() - 16);
        $pdf->Cell(247, 16, utf8_decode(''), 1, 'C');
        $pdf->SetXY($pdf->GetX() - 30, $pdf->GetY());
        $pdf->Cell(30, 20, utf8_decode('Elaboró:'), 1, 0, 'C', true);
        $pdf->SetXY($pdf->GetX(), $pdf->GetY());
        $pdf->Cell(108.5, 20, utf8_decode($vista_docente->nombre), 1, 0, 'C',);
        $pdf->SetXY($pdf->GetX(), $pdf->GetY());
        foreach ($carreras as $carrera) {
            $pdf->Cell(30, 20, utf8_decode('Autorizó:'), 1, 0, 'C', true);
            $pdf->SetXY($pdf->GetX(), $pdf->GetY());
            $pdf->Cell(108.5, 20, utf8_decode($carrera->nombre), 1, 0, 'C',);
        }
        $pdf->AddPage();
        $pdf->Image(public_path('img/img_1.png'), 120, 2, 60, 30);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetXY($pdf->GetX() + 5, $pdf->GetY() + 25);
        $pdf->Cell(0, 10, utf8_decode('TECNOLÓGICO DE ESTUDIOS SUPERIORES DE VALLE DE BRAVO'), 0, 1, 'C');
        $pdf->Ln(2);
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(0, 10, utf8_decode('PLANEACIÓN DE PROYECTOS Y/O PRÁCTICAS'), 1, 0, 'C', true);
        $texto_proyecto = utf8_decode("No. de proyecto\n/práctica:");
        $ancho_columna_proyecto = 50;
        $altura_linea = 5;
        $lineas_proyecto = explode("\n", $texto_proyecto);
        $num_lineas_proyecto = count($lineas_proyecto);
        $altura_total_proyecto = $num_lineas_proyecto * $altura_linea;
        $pdf->SetXY($pdf->GetX() - 277, $pdf->GetY() + 10);
        $pdf->MultiCell($ancho_columna_proyecto, $altura_linea, $texto_proyecto, 1, 'C');
        $pdf->SetXY($pdf->GetX() - 247, $pdf->GetY() - $altura_total_proyecto);
        $pdf->Cell(50, $altura_total_proyecto, utf8_decode('Unidad:'), 1, 0, 'C');
        $pdf->SetXY($pdf->GetX() - 297, $pdf->GetY());
        $pdf->Cell(100, $altura_total_proyecto, utf8_decode('Nombre del proyecto /práctica:'), 1, 0, 'C');
        $pdf->SetXY($pdf->GetX() - 297, $pdf->GetY());
        $pdf->Cell(77, $altura_total_proyecto, utf8_decode('Competencia:'), 1, 0, 'C');
        $pdf->SetXY($pdf->GetX() - 277, $pdf->GetY() + 10);


        function getCellHeightcompetencia($pdf, $width, $text)
        {
            $lineHeight = 10;
            $textWidth = $pdf->GetStringWidth($text);
            $lineCount = ceil($textWidth / ($width-5));
            return $lineHeight * $lineCount;
        }



        $contadorP = 1;
        foreach ($pp as $proyectosPorUnidad) {
            foreach ($proyectosPorUnidad as $proyecto) {

                $pdf->SetFont('Arial', '', 8);
                $numero      = $this->textoPdf($proyecto->numero);
                $descripcion = $this->textoPdf($proyecto->Descripcion_p);
                $competencia = $this->textoPdf($proyecto->competenciaU);


                $widthNumero       = 50;
                $widthDescripcion  = 100;
                $widthCompetencia  = 77;

                $x = $pdf->GetX();
                $y = $pdf->GetY();

                $alturaDescripcion = getCellHeightcompetencia($pdf, $widthDescripcion, $descripcion);
                $alturaCompetencia = getCellHeightcompetencia($pdf, $widthCompetencia, $competencia);
                $cellHeight = (max($alturaDescripcion, $alturaCompetencia, 7) / 10) * 7;

                if($numero == 3)
                {
                    //dd($alturaDescripcion,$alturaCompetencia);
                }

                //dd($cellHeight);

                $pdf->Cell($widthNumero, $cellHeight, $contadorP, 1, 0, 'C');
                $pdf->Cell($widthNumero, $cellHeight, $numero, 1, 0, 'C');

                $startX = $pdf->GetX();
                $startY = $pdf->GetY();


                $pdf->MultiCell($widthDescripcion, 7, $descripcion, 0, 'J');
                $pdf->SetXY($startX + $widthDescripcion, $startY);
                $pdf->MultiCell($widthCompetencia, 7, $competencia, 0, 'J');
                $pdf->SetY($startY + $cellHeight);
                $pdf->Rect($startX + $widthDescripcion, $startY, $widthCompetencia, $cellHeight);
                $pdf->Rect($startX, $startY, $widthDescripcion, $cellHeight);



                $contadorP++;
            }
        }




        /*
                foreach ($fechas_subtemas_eventos as $fecha => $data) {
                    $subtemas_eventos_concat = implode("\n", $data['subtemas_eventos']);
                    $estrategiasRN = implode("\n", $data['estrategias']);
                    $estrategias_concat = str_replace("\r\n", ' ', $estrategiasRN);
                    $subtemas_eventos_concat = str_replace("\n", ' ', $subtemas_eventos_concat);

                    $subtema_evento_altura = getCellHeight($pdf, 80, utf8_decode($subtemas_eventos_concat));
                    $estrategia_altura = getCellHeight($pdf, 147, utf8_decode($estrategias_concat));
                    $altura_fila = (max($subtema_evento_altura, $estrategia_altura, 5)/10)*7;
                    $pdf->Cell(20, $altura_fila, $data['contador'], 1, 0, 'C');
                    $pdf->Cell(30, $altura_fila, utf8_decode($fecha), 1, 0, 'C');
                    $x_subtemas = $pdf->GetX();
                    $y_subtemas = $pdf->GetY();
                    if($subtema_evento_altura > $estrategia_altura){
                        $pdf->MultiCell(80, 7, utf8_decode($subtemas_eventos_concat), 1, 'L');
                        $pdf->SetXY($x_subtemas + 80, $y_subtemas);
                        $pdf->MultiCell(147, 7, utf8_decode($estrategias_concat), 0, 'C');
                        $pdf->SetY($y_subtemas + $altura_fila);
                        $pdf->Rect($x_subtemas+80,$y_subtemas,147,$altura_fila);
                    }else{
                        $pdf->MultiCell(80, 7, utf8_decode($subtemas_eventos_concat), 0, 'L');
                        $pdf->SetXY($x_subtemas + 80, $y_subtemas);
                        $pdf->MultiCell(147, 7, utf8_decode($estrategias_concat), 1, 'J');
                        $pdf->SetY($y_subtemas + $altura_fila);
                        $pdf->Rect($x_subtemas,$y_subtemas,80,$altura_fila);
                    }
                }
        */


        $pdf->AddPage();
        $pdf->Image(public_path('img/img_1.png'), 120, 2, 60, 30);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetXY($pdf->GetX() + 5, $pdf->GetY() + 25);
        $pdf->Cell(0, 10, utf8_decode('TECNOLÓGICO DE ESTUDIOS SUPERIORES DE VALLE DE BRAVO'), 0, 1, 'C');
        $pdf->Ln(2);
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(0, 10, utf8_decode('Fuentes de información adicionales:'), 1, 1, 'C', true);
        foreach ($datos_mat as $fuentes) {
            $pdf->SetFont('Arial', 'B', 8);
            $fuentes->fuentes_i = utf8_decode($fuentes->fuentes_i);
            $fuentes->fuentes_i = str_replace("\r\n", ' ', $fuentes->fuentes_i);
            $pdf->MultiCell(0, 7,$fuentes->fuentes_i, 1, 'L');
        }
        //$pdfTMP->Output();
        //exit;
        $pdf->Output();
        exit;
    }



    /**
     * Obtiene fechas de evaluación de la unidad inmediatamente posterior.
     *
     * Regla obligatoria:
     * - Unidad 1 comparte solo con unidad 2.
     * - Unidad 2 comparte solo con unidad 3.
     * - Unidad 3 comparte solo con unidad 4.
     * - No se permite saltar unidades.
     *
     * Se usa el número de unidad, no el id_unidad, porque id_unidad puede no ser consecutivo.
     *
     * @param  \App\Models\Planeaciones\PlanUnidade  $unidad
     * @param  string|int  $grupo
     * @param  int  $idEncabezado
     * @return array
     */
    private function obtenerFechasUnidadPosteriorConsecutiva($unidad, $grupo, $idEncabezado)
    {
        if (!$unidad || !$idEncabezado || $unidad->numero === null) {
            return [];
        }

        $numeroUnidadPosterior = ((int) $unidad->numero) + 1;

        $unidadPosterior = PlanUnidade::join('plan_control_admins', 'plan_unidades.id_unidad', '=', 'plan_control_admins.id_unidad')
            ->where('plan_unidades.id_temario', $unidad->id_temario)
            ->where('plan_unidades.numero', $numeroUnidadPosterior)
            ->where('plan_control_admins.id_encabezado', $idEncabezado)
            ->where('plan_control_admins.grupo', $grupo)
            ->select(
                'plan_unidades.nombre',
                'plan_unidades.numero',
                'plan_unidades.id_unidad',
                'plan_control_admins.id_unidad as admin_id_unidad',
                'plan_control_admins.fecha_evaluacion',
                'plan_control_admins.fecha_revision',
                'plan_control_admins.fecha_entrega'
            )
            ->first();

        if (!$unidadPosterior) {
            return [];
        }

        if (!$unidadPosterior->fecha_evaluacion || !$unidadPosterior->fecha_revision || !$unidadPosterior->fecha_entrega) {
            return [];
        }

        return [
            'numero_unidad' => $unidadPosterior->numero,
            'fecha_evaluacion' => Carbon::parse($unidadPosterior->fecha_evaluacion)->format('d-m-Y'),
            'fecha_revision' => Carbon::parse($unidadPosterior->fecha_revision)->format('d-m-Y'),
            'fecha_entrega' => Carbon::parse($unidadPosterior->fecha_entrega)->format('d-m-Y'),
        ];
    }





    private function addFooter($pdf)
    {
        $pdf->SetY(-5);
        $pdf->SetFont('Arial', 'I', 8);
        $pdf->Cell(0, 10, 'F54/PSGOE/13 V. 1 31/10/2024', 0, 0, 'R');
    }





}
