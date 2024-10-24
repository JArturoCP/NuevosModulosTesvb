<?php
namespace App\Http\Controllers\Planeaciones;
use App\Http\Controllers\Controller;
use App\Models\GnralMaterias;
use App\Models\GnralPeriodoCarreras;
use App\Models\plandiscapacidad_descripciones;
use App\Models\Planeaciones\DiscapacidadDescripcion;
use App\Models\Planeaciones\Plan_ejes;
use App\Models\Planeaciones\Plan_factores;
use App\Models\Planeaciones\Plan_Pase_Cal;
use App\Models\Planeaciones\plan_sistema_evaluacion;
use App\Models\Planeaciones\Planeacion;
use App\Models\Planeaciones\PlanEncabezado;
use App\Models\Planeaciones\PlanEstrategia;
use App\Models\Planeaciones\PlanProyectoPractica;
use App\Models\Planeaciones\PlanResDiagnostico;
use App\Models\Planeaciones\PlanSecuenciaDidactica;
use App\Models\Planeaciones\PlanSubtema;
use App\Models\Planeaciones\PlanTemario;
use App\Models\Planeaciones\PlanUnidade;
use App\Models\Planeaciones\PlanIndices;
use App\Models\Planeaciones\Archivo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;


class VistaDocenteController extends Controller
{
    public function index(Request $request)
    {
        $vista_docente = GnralMaterias::vista_docente( session('id_docente'),session('id_periodo'));
        $materias_carrera = GnralMaterias::materias_carrera( session('id_docente'), session('id_periodo'));
        $id_temario = session('id_temario');
        $grupo = session('grupo');
        $id_periodo = session('id_periodo');
        $id_materia = session('id_materia');
        $archivo = Archivo::where('id_temario', $id_temario)->where('grupo', $grupo)->first();
        return view('planeaciones.vista_docente.index', compact('vista_docente', 'materias_carrera','archivo'));
    }

    protected function Listarcarrera(Request $request, $id_carrera)
    {
        $id_periodo_carrera=GnralPeriodoCarreras::where([
            ['id_periodo',session('id_periodo')],
            ['id_carrera',$id_carrera]
        ])->first();
        session(["id_periodo_carrera"=>$id_periodo_carrera->id_periodo_carrera]);
        session(["id_carrera"=>$id_carrera]);
        $encabezado = PlanEncabezado::where('id_carrera', $id_carrera)->get();
        $vista_docente = GnralMaterias::vista_docente( session('id_docente'), session('id_periodo'));
        $materias_docente = GnralMaterias::materias_docente( session('id_docente'), session('id_periodo'), $id_carrera);
        $planEncabezado = PlanEncabezado::where(['id_personal'=>  session('id_docente'), 'id_periodo' => session('id_periodo')])->get();
        $materias = PlanEncabezado::materias_docente($id_carrera);
        $materiasGrup = $materias->groupBy('descripcion');
        //return compact("vista_docente", "materias_docente", "materias", "materiasGrup");
        //return $materias_docente;
        // dd($materias_docente);
        return view("planeaciones.vista_docente.planear", compact("vista_docente", "materias", "materias_docente","id_carrera"));
    }


    public function datos_matDoc(Request $request, $id_temario, $grupo)
    {
        $periodo = session('id_periodo');
        $temario = PlanTemario::findOrFail($id_temario);
        $datos_mat = PlanTemario::datos_m($temario->id_materia);
        $subtemas = PlanTemario::temas($temario->id_materia);
        $productos_sesion = Planeacion::productos_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        $archivo = Archivo::where('id_temario', $id_temario)->where('grupo', $grupo)->first();
        $planEncabezado = PlanEncabezado::firstOrCreate([
            'id_carrera' => session('id_carrera'),
            'id_periodo' => session('id_periodo'),
            'id_temario' => $id_temario,
            'grupo' => $grupo,
            'id_personal' =>  session('id_docente')
        ]);

        $vista_docente = GnralMaterias::vista_docente(session('id_docente'), session('id_periodo'));
        $unidades = PlanUnidade::where('id_temario', $id_temario)
            ->get();
        $id_materia = $temario->id_materia;
        $plan_encabezado = $planEncabezado->id_encabezado;
        $unidades = Planeacion::getUnidadesWithSesiones($id_temario, $grupo, $plan_encabezado);

        $horas_por_unidad = [];

        foreach($unidades as $unidad) {
            $total_teoria = 0;
            $total_practica = 0;

            foreach($unidad->sesiones as $sesion)
            {
                if(isset($sesion->horas_teoria))
                {
                    $total_teoria += $sesion->horas_teoria;
                }
                if(isset($sesion->horas_practica))
                {
                    $total_practica += $sesion->horas_practica;
                }
            }

            $horas_por_unidad[$unidad->id_unidad] = [
                'nombre_unidad' => $unidad->nombre,
                'total_teoria' => $total_teoria,
                'total_practica' => $total_practica
            ];
        }
        //arriba ok

        $datos_materia_docente = Planeacion::datos_mat_docente($id_temario, session('id_periodo'), session('id_carrera'),  session('id_docente'), $grupo);
        $fechas_para_planear = Planeacion::fechas_no_laborales( session('id_docente'), session('id_periodo'), session('id_periodo_carrera'),$grupo,$temario->id_materia);
        $sesion = Planeacion::actividades_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        $planEncabezado = PlanEncabezado::where(['id_personal'=>  session('id_docente'), 'id_periodo' => session('id_periodo'), 'id_temario' => $temario->id_temario, 'grupo'=>$grupo])->get();
        $contenido = Planeacion::contenidoTabla($id_temario, $grupo);
        $factores = Plan_factores::select("id_factor","desc_factor")->get()->pluck("desc_factor","id_factor");
        $ejes = plan_ejes::all();
        $fecha_eva = Planeacion::fechas_eva($id_temario, $grupo);
        $pp = Planeacion::proyectoPractica($id_temario, $grupo);
        $productos_sesion = Planeacion::productos_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo );
        $subtemas_sesion = Planeacion::subtemas_sesion($id_temario, $periodo,  session('id_carrera'), $grupo );
        $estrategias_sesion = Planeacion::estrategias_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo );
        $fechas_sesion = Planeacion::fechas_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo);





        foreach ($fecha_eva as $key => $fecha )
        {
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
        /*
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
        }*/


        $grupo = substr($grupo,2,1);

        $descripcion = DiscapacidadDescripcion::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();


        $descripciondiagnostico = PlanResDiagnostico::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        $indice = PlanIndices::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        $result = Planeacion::obtenerEstadisticas($periodo, $temario, $grupo);

        $registros = plan_sistema_evaluacion::where('id_encabezado', $id_temario)->get();
        //dd($archivo);

        return view('planeaciones.vista_docente.modal_planear', compact(
            'datos_materia_docente', 'vista_docente', 'datos_mat',
            'planEncabezado', 'sesion', 'fechas_para_planear', 'fechas_sesion',
            'productos_sesion', 'subtemas_sesion', 'estrategias_sesion', 'contenido',
            'fecha_eva', 'pp', 'subtemas', 'result', 'ejes', 'factores', 'id_temario','grupo','descripcion'
            ,'descripciondiagnostico','registros','unidades','indice', 'horas_por_unidad','archivo','productos_sesion'
        ));

    }


    function guardarDescripcionDiscapacidad($id_temario, $grupo)
    {
        request()->validate([
            'descripcion' => 'required|string'
        ]);

        $descripcion = new DiscapacidadDescripcion();
        $descripcion->id_temario = $id_temario;
        $descripcion->grupo = $grupo;
        $descripcion->descripcion = request('descripcion');
        $descripcion->save();

        return redirect()->back()->with('success', 'Descripción guardada con éxito.');
    }

    public function editarDescripcionDiscapacidad($id_temario, $grupo) {
        $descripcion = DiscapacidadDescripcion::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        return view('vista_docente.modal_editar_discapacidad', compact('descripcion', 'id_temario', 'grupo'));
    }

    public function actualizarDescripcionDiscapacidad(Request $request, $id_temario, $grupo) {
        $request->validate([
            'descripcion' => 'required|string|max:1000',
        ]);

        $descripcion = DiscapacidadDescripcion::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        $descripcion->descripcion = $request->input('descripcion');
        $descripcion->save();

        return redirect()->back()->with('success', 'Descripción actualizada con éxito');
    }

    public function guardarDescripcionDiagnostico(Request $request, $id_temario, $grupo)
    {
        $request->validate([
            'descripcion' => 'required|string'
        ]);

        PlanResDiagnostico::create([
            'id_temario' => $id_temario,
            'grupo' => $grupo,
            'descripcion' => $request->descripcion
        ]);

        return redirect()->back()->with('success', 'Descripción guardada con éxito.');
    }

    public function actualizarDescripcionDiagnostico(Request $request, $id_temario, $grupo)
    {
        $request->validate([
            'descripcion' => 'required|string|max:1000',
        ]);

        $descripcion = PlanResDiagnostico::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        $descripcion->descripcion = $request->input('descripcion');
        $descripcion->save();

        return redirect()->back()->with('success', 'Descripción actualizada con éxito');
    }


    public function eliminarSistemaEvaluacion(Request $request)
    {
        $id_unidad = $request->input('id_unidad');
        $id_encabezado = $request->input('id_encabezado');

        // Verificar si existe el registro antes de intentar eliminarlo
        $registros = Plan_sistema_evaluacion::where('id_unidad', $id_unidad)
            ->where('id_encabezado', $id_encabezado)
            ->get();

        if ($registros->isEmpty()) {
            return redirect()->back()->with('error', 'No se encontraron registros para eliminar.');
        }

        // Eliminar los registros encontrados
        Plan_sistema_evaluacion::where('id_unidad', $id_unidad)
            ->where('id_encabezado', $id_encabezado)
            ->delete();

        return redirect()->back()->with('success', 'Registros eliminados con éxito.');
    }

    public function eliminarDescripcion($id_temario, $grupo)
    {
        $descripcion = DiscapacidadDescripcion::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        if ($descripcion) {
            $descripcion->delete();
        }

        return redirect()->back()->with('success', 'Descripción eliminada con éxito.');
    }


    public function eliminarDescripcionDiagnostico($id_temario, $grupo)
    {
        // Buscar la descripción diagnóstica basada en id_temario y grupo
        $descripciondiagnostico = PlanResDiagnostico::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        // Verificar si la descripción existe
        if ($descripciondiagnostico) {
            // Eliminar la descripción
            $descripciondiagnostico->delete();

            // Redirigir con un mensaje de éxito
            return redirect()->back()->with('success', 'Descripción diagnóstica eliminada correctamente.');
        }

        // Si no se encuentra la descripción, redirigir con un mensaje de error
        return redirect()->back()->with('error', 'Descripción diagnóstica no encontrada.');
    }

    public function guardarIndice($id_temario, $grupo)
    {
        request()->validate([
            'desc_indice' => 'required|string'
        ]);

        $indice = new PlanIndices();
        $indice->id_temario = $id_temario;
        $indice->grupo = $grupo;
        $indice->desc_indice = request('desc_indice');
        $indice->save();

        return redirect()->back()->with('success', 'Índice de aprovechamiento guardado con éxito.');
    }
    public function editarIndice($id_temario, $grupo)
    {
        // Consultar el índice basado en temario y grupo
        $indice = PlanIndices::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        // Retornar la vista para editar el índice
        return view('vista_docente.modal_editar_indice', compact('indice', 'id_temario', 'grupo'));
    }
    public function actualizarIndiceAprovechamiento(Request $request, $id_temario, $grupo)
    {
        // Validar el campo desc_indice
        $request->validate([
            'desc_indice' => 'required|string|max:1000',
        ]);

        // Buscar el índice usando id_temario y grupo
        $indice = PlanIndices::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        // Verificar si el índice existe
        if ($indice) {
            // Actualizar la descripción del índice
            $indice->desc_indice = $request->input('desc_indice');
            $indice->save();

            // Redirigir con un mensaje de éxito
            return redirect()->back()->with('success', 'Índice de aprovechamiento actualizado con éxito.');
        }

        // Si no se encuentra el índice, redirigir con un mensaje de error
        return redirect()->back()->with('error', 'Índice no encontrado.');
    }

    public function eliminarIndice($id_temario, $grupo)
    {
        // Buscar el índice usando id_temario y grupo
        $indice = PlanIndices::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        // Verificar si el índice existe
        if ($indice) {
            // Eliminar el índice
            $indice->delete();

            // Redirigir con un mensaje de éxito
            return redirect()->back()->with('success', 'Índice de aprovechamiento eliminado correctamente.');
        }

        // Si no se encuentra el índice, redirigir con un mensaje de error
        return redirect()->back()->with('error', 'Índice no encontrado.');
    }

    public function cargarPdf(Request $request, $id_temario, $grupo)
    {

        $request->validate([
            'pdf_file' => 'required|file|mimes:pdf|max:2048',
        ]);

        $archivo = new Archivo();
        $archivo->id_temario = $id_temario;
        $archivo->grupo = $grupo;
        $archivo->archivo = $request->file('pdf_file')->store('pdfs', 'public');

        if ($archivo->save()) {
            return redirect()->back()->with('success', 'PDF cargado con éxito.');
        } else {
            return redirect()->back()->with('error', 'Error al cargar el PDF.');
        }
    }

    public function verPdf($id_temario, $grupo)
    {
        $archivo = Archivo::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        if ($archivo) {
            return response()->file(storage_path('app/public/' . $archivo->archivo));
        } else {
            return redirect()->back()->with('error', 'No se encontró el PDF.');
        }
    }

    public function editarPdf(Request $request, $id_temario, $grupo)
    {
        $request->validate([
            'pdf_file' => 'required|file|mimes:pdf|max:2048',
        ]);

        $archivo = Archivo::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        if ($archivo) {
            $archivo->archivo = $request->file('pdf_file')->store('pdfs', 'public');
            if ($archivo->save()) {
                return redirect()->back()->with('success', 'PDF editado con éxito.');
            } else {
                return redirect()->back()->with('error', 'Error al editar el PDF.');
            }
        } else {
            return redirect()->back()->with('error', 'No se encontró el PDF.');
        }
    }

    public function borrarPdf($id_temario, $grupo)
    {
        $archivo = Archivo::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        if ($archivo) {
            if ($archivo->delete()) {
                return redirect()->back()->with('success', 'PDF eliminado con éxito.');
            } else {
                return redirect()->back()->with('error', 'Error al eliminar el PDF.');
            }
        } else {
            return redirect()->back()->with('error', 'No se encontró el PDF.');
        }
    }

}
