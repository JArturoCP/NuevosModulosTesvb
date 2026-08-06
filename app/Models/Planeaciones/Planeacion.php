<?php
namespace App\Models\Planeaciones;
use App\Models\GnralMaterias;
use App\Models\GnralPeriodo;
use App\Models\Planeaciones;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Planeacion extends Model
{
    use HasFactory;
    protected function datos_mat_docente($id_temario, $id_periodo, $id_carrera, $id_docente, $grupo)
    {
        //dd($id_temario, $id_periodo, $id_carrera, $id_docente, $grupo);
        $prueba = PlanEncabezado::where(['id_temario'=>$id_temario,'id_periodo'=>$id_periodo,'id_personal'=>$id_docente,'grupo'=>$grupo])->first();
        if ($prueba == null) {
            $prueba = PlanEncabezado::create([
                'id_encabezado' => 0,
                'id_carrera' => ($id_carrera),
                'id_periodo' => ($id_periodo),
                'id_temario' => ($id_temario),
                'grupo' => $grupo,
                'id_personal' => $id_docente
            ]);

        }

        $datos_materia_docente = GnralMaterias::join("gnral_reticulas", "gnral_materias.id_reticula", "gnral_reticulas.id_reticula")
            ->join("gnral_materias_perfiles", "gnral_materias_perfiles.id_materia", "gnral_materias.id_materia")
            ->join("gnral_horas_profesores", "gnral_materias_perfiles.id_materia_perfil", "gnral_horas_profesores.id_materia_perfil")
            ->join("gnral_horarios", "gnral_horarios.id_horario_profesor", "gnral_horas_profesores.id_horario_profesor")
            ->join("gnral_periodo_carreras", "gnral_periodo_carreras.id_periodo_carrera", "gnral_horarios.id_periodo_carrera")
            ->join("gnral_periodos", "gnral_periodos.id_periodo", "gnral_periodo_carreras.id_periodo")
            ->join("gnral_carreras", "gnral_carreras.id_carrera", "gnral_periodo_carreras.id_carrera")
            ->join("gnral_semestres", "gnral_materias.id_semestre", "gnral_semestres.id_semestre")
            ->join("plan_temarios", "gnral_materias.id_materia", "plan_temarios.id_materia")
            ->select("gnral_horarios.id_personal", "gnral_materias.nombre as materia", "gnral_semestres.descripcion", DB::raw('CONCAT(gnral_materias.id_semestre,"0",gnral_horas_profesores.grupo) as grupo'), "plan_temarios.competencia_d", "plan_temarios.fuentes_i", "plan_temarios.id_temario")
            ->where("plan_temarios.id_temario", $id_temario)
            ->where("gnral_periodos.id_periodo", $id_periodo)
            ->where(DB::raw('CONCAT(gnral_materias.id_semestre,"0",gnral_horas_profesores.grupo)'), $grupo)
            ->get();


        return $datos_materia_docente;
    }

    protected function fechas_no_laborales($id_docente, $id_periodo, $id_periodo_carrera, $grupo, $id_materia)
    {
        $grupo = substr($grupo, 2, 1);

        $Fecha_periodo = GnralPeriodo::select('fecha_inicio', 'fecha_termino')
            ->where('id_periodo', session('id_periodo'))
            ->first();
        $fechaInicioDB = $Fecha_periodo->fecha_inicio;
        $fechaTerminoDB = $Fecha_periodo->fecha_termino;

        $fechas_calificaciones = Plan_Pase_Cal::select('f_inicio', 'f_final')
            ->where('id_periodo', session('id_periodo'))
            ->first();
        $f_final = $fechas_calificaciones->f_final ?? $fechaTerminoDB;

        // Obtener fechas de vacaciones
        $Fecha_vacaciones = PlanDiasVacaciones::select('f_inicio', 'f_final')
            ->where('id_periodo', session('id_periodo'))
            ->first();
        $inicio_vacaciones = $Fecha_vacaciones->f_inicio ?? '00-00-0000';
        $final_vacaciones = $Fecha_vacaciones->f_final ?? '00-00-0000';
        $periodo_vacaciones = CarbonPeriod::create($inicio_vacaciones, $final_vacaciones);

        $startDate = Carbon::createFromFormat('Y-m-d', $fechaInicioDB)->format('d-m-Y');
        $endDate = Carbon::createFromFormat('Y-m-d', $f_final)->format('d-m-Y');

        $noLaborables = PlanDiasNoLaborale::where("id_periodo", $id_periodo)
            ->pluck("fecha");

        $diasClase = GnralMaterias::join("gnral_materias_perfiles", "gnral_materias_perfiles.id_materia", "gnral_materias.id_materia")
            ->join("gnral_horas_profesores", "gnral_materias_perfiles.id_materia_perfil", "gnral_horas_profesores.id_materia_perfil")
            ->join("hrs_rhps", "hrs_rhps.id_hrs_profesor", "gnral_horas_profesores.id_hrs_profesor")
            ->join("hrs_semanas", "hrs_semanas.id_semana", "hrs_rhps.id_semana")
            ->join("gnral_horarios", "gnral_horarios.id_horario_profesor", "gnral_horas_profesores.id_horario_profesor")
            ->join("gnral_periodo_carreras", "gnral_periodo_carreras.id_periodo_carrera", "gnral_horarios.id_periodo_carrera")
            ->where("gnral_horarios.id_personal", $id_docente)
            ->where("gnral_materias.id_materia", $id_materia)
            ->where("gnral_periodo_carreras.id_periodo", $id_periodo)
            ->where("gnral_horas_profesores.grupo", $grupo)
            ->where("gnral_periodo_carreras.id_periodo_carrera", $id_periodo_carrera)
            ->pluck("hrs_semanas.dia")
            ->unique();

        $diasClaseNumericos = $diasClase->map(function($dia) {
            switch (strtolower($dia)) {
                case 'lunes':
                    return 1;
                case 'martes':
                    return 2;
                case 'miércoles':
                case 'miercoles':
                    return 3;
                case 'jueves':
                    return 4;
                case 'viernes':
                    return 5;
                case 'sábado':
                case 'sabado':
                    return 6;
                case 'domingo':
                    return 7;
                default:
                    return null;
            }
        })->filter();
        $diasLaborables = collect([]);
        CarbonPeriod::create($startDate, $endDate)->forEach(function (Carbon $date) use ($diasLaborables, $diasClaseNumericos, $noLaborables, $periodo_vacaciones) {
            if (
                $diasClaseNumericos->contains($date->dayOfWeekIso) &&
                !$noLaborables->contains($date->toDateString()) &&
                !$periodo_vacaciones->contains($date)
            ) {
                $diasLaborables->push($date->format('d-m-Y'));
            }
        });

        return $diasLaborables;
    }



    /**
     * Obtiene las fechas que ya tienen una secuencia creada, pero cuya sesión
     * no está completa y por ello puede desaparecer de las consultas que usan
     * INNER JOIN con producto, estrategia y contenido.
     *
     * Una sesión se considera completa cuando tiene:
     * - fecha y unidad;
     * - al menos un subtema válido o un evento válido;
     * - al menos un producto válido;
     * - al menos una estrategia válida.
     */
    public static function fechasOcupadasIncompletas($id_encabezado)
    {
        return PlanSecuenciaDidactica::from('plan_secuencia_didacticas as psd')
            ->join('plan_encabezado as penc', 'penc.id_encabezado', '=', 'psd.id_encabezado')
            ->leftJoin('plan_unidades as pu', function ($join) {
                $join->on('pu.id_unidad', '=', 'psd.id_unidad')
                    ->on('pu.id_temario', '=', 'penc.id_temario');
            })
            ->where('psd.id_encabezado', $id_encabezado)
            ->select(
                'psd.id_secuencia',
                'psd.fecha_sesion',
                'psd.id_unidad',
                'pu.id_unidad as id_unidad_valida',
                'pu.numero as unidad',
                'pu.nombre as nombre_unidad'
            )
            ->selectRaw('EXISTS (
                SELECT 1
                FROM plan_sub_sesion pss
                INNER JOIN plan_subtemas pst ON pst.id_subtema = pss.id_subtema
                WHERE pss.id_secuencia = psd.id_secuencia
                  AND pst.id_unidad = psd.id_unidad
            ) as tiene_subtema')
            ->selectRaw('EXISTS (
                SELECT 1
                FROM plan_eventos_sesion pes
                INNER JOIN plan_eventos pe ON pe.id_evento = pes.id_evento
                WHERE pes.id_secuencia = psd.id_secuencia
                  AND pes.id_unidad = psd.id_unidad
            ) as tiene_evento')
            ->selectRaw('EXISTS (
                SELECT 1
                FROM plan_prod_sesion pps
                INNER JOIN plan_factores pf ON pf.id_factor = pps.id_productos
                WHERE pps.id_secuencia = psd.id_secuencia
            ) as tiene_producto')
            ->selectRaw('EXISTS (
                SELECT 1
                FROM plan_estra_sesion pestr
                INNER JOIN plan_estrategias pe ON pe.id_estrategia = pestr.id_estrategia
                WHERE pestr.id_secuencia = psd.id_secuencia
            ) as tiene_estrategia')
            ->orderBy('psd.fecha_sesion')
            ->orderBy('psd.id_secuencia')
            ->get()
            ->filter(function ($sesion) {
                $tieneContenido = (bool) $sesion->tiene_subtema || (bool) $sesion->tiene_evento;

                return empty($sesion->fecha_sesion)
                    || empty($sesion->id_unidad_valida)
                    || !$tieneContenido
                    || !(bool) $sesion->tiene_producto
                    || !(bool) $sesion->tiene_estrategia;
            })
            ->map(function ($sesion) {
                $faltantes = [];

                if (empty($sesion->fecha_sesion)) {
                    $faltantes[] = 'fecha de sesión';
                }

                if (empty($sesion->id_unidad_valida)) {
                    $faltantes[] = 'unidad válida de este temario';
                }

                if (!(bool) $sesion->tiene_subtema && !(bool) $sesion->tiene_evento) {
                    $faltantes[] = 'subtema o evento';
                }

                if (!(bool) $sesion->tiene_producto) {
                    $faltantes[] = 'producto';
                }

                if (!(bool) $sesion->tiene_estrategia) {
                    $faltantes[] = 'estrategia';
                }

                $sesion->faltantes = $faltantes;
                $sesion->faltantes_texto = implode(', ', $faltantes);
                $sesion->fecha_formateada = $sesion->fecha_sesion
                    ? Carbon::parse($sesion->fecha_sesion)->format('d-m-Y')
                    : 'Sin fecha';

                return $sesion;
            })
            ->values();
    }

    protected function actividades_sesion($id_temario, $id_periodo, $id_carrera, $grupo){
        $ses = Planeaciones\PlanSecuenciaDidactica::join("plan_prod_sesion", "plan_prod_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_estra_sesion", "plan_estra_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_sub_sesion", "plan_sub_sesion.id_secuencia", "plan_estra_sesion.id_secuencia")
            ->join("plan_encabezado", "plan_encabezado.id_encabezado", "plan_secuencia_didacticas.id_encabezado")
            ->join("plan_factores", "plan_factores.id_factor", "plan_prod_sesion.id_productos")
            ->join("plan_estrategias", "plan_estrategias.id_estrategia", "plan_estra_sesion.id_estrategia")
            ->join("plan_subtemas", "plan_subtemas.id_subtema", "plan_sub_sesion.id_subtema")
            ->join("plan_unidades", "plan_unidades.id_unidad", "plan_subtemas.id_unidad")
            ->where("plan_unidades.id_temario", $id_temario)
            ->where("plan_encabezado.id_periodo", $id_periodo)
            ->where("plan_encabezado.id_carrera", $id_carrera)
            ->where("plan_encabezado.grupo", $grupo)
            ->select('plan_secuencia_didacticas.fecha_sesion as fecha','plan_unidades.numero as unidad', 'plan_secuencia_didacticas.horas_practica', 'plan_secuencia_didacticas.horas_teoria')
            ->distinct()->get()
            ->groupBy('unidad');
        return $ses;
    }
    protected function actividades_sesion2($id_temario, $id_periodo, $id_carrera, $grupo){
        $ses = Planeaciones\PlanSecuenciaDidactica::join("plan_prod_sesion", "plan_prod_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_estra_sesion", "plan_estra_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_sub_sesion", "plan_sub_sesion.id_secuencia", "plan_estra_sesion.id_secuencia")
            ->join("plan_encabezado", "plan_encabezado.id_encabezado", "plan_secuencia_didacticas.id_encabezado")
            ->join("plan_factores", "plan_factores.id_factor", "plan_prod_sesion.id_productos")
            ->join("plan_estrategias", "plan_estrategias.id_estrategia", "plan_estra_sesion.id_estrategia")
            ->join("plan_subtemas", "plan_subtemas.id_subtema", "plan_sub_sesion.id_subtema")
            ->join("plan_unidades", "plan_unidades.id_unidad", "plan_subtemas.id_unidad")
            ->where("plan_unidades.id_temario", $id_temario)
            ->where("plan_encabezado.id_periodo", $id_periodo)
            ->where("plan_encabezado.id_carrera", $id_carrera)
            ->where("plan_encabezado.grupo", $grupo)
            ->select("plan_secuencia_didacticas.id_secuencia","plan_sub_sesion.id_subtema","plan_estra_sesion.id_estrategia","plan_prod_sesion.id_productos","plan_unidades.numero as unidad","plan_subtemas.descripcion as subtema", "plan_estrategias.estrategias", "plan_factores.desc_factor as producto", "plan_secuencia_didacticas.horas_teoria", "plan_secuencia_didacticas.horas_practica", "plan_secuencia_didacticas.fecha_sesion", "plan_secuencia_didacticas.numero_sesion")
            ->orderBy('fecha_sesion', 'asc')

            //->get()->groupBy('unidad');
            ->distinct('subtema')->get()->groupBy('unidad');
        return $ses;
    }

    protected function fechas_sesion($id_temario, $id_periodo, $id_carrera, $grupo)
    {
        $id_persona = session('id_docente');
        //dd($id_persona);

        // Obtener las fechas de evaluación, revisión y entrega
        $fechas_evaluacion = $this->fecha_eva($id_temario, $grupo);

        // Extraer las fechas de evaluación, revisión y entrega de cada unidad
        $fechas_excluidas = [];
        foreach ($fechas_evaluacion as $unidad) {
            foreach ($unidad as $control) {
                // Agregar las fechas de evaluación, revisión y entrega a la lista de fechas excluidas
                if ($control->fecha_evaluacion) {
                    $fechas_excluidas[] = $control->fecha_evaluacion;
                }
                if ($control->fecha_revision) {
                    $fechas_excluidas[] = $control->fecha_revision;
                }
                /*if ($control->fecha_entrega) {
                    $fechas_excluidas[] = $control->fecha_entrega;
                }*/
            }
        }
//dd($fechas_excluidas);

        //dd($user);

        // Consultar las fechas de sesión y excluir las fechas de evaluación, revisión y entrega
        $fechas = $ses = Planeaciones\PlanSecuenciaDidactica::leftJoin("plan_prod_sesion", "plan_prod_sesion.id_secuencia", "=", "plan_secuencia_didacticas.id_secuencia")
            ->leftJoin("plan_eventos_sesion", "plan_eventos_sesion.id_secuencia", "=", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_estra_sesion", "plan_estra_sesion.id_secuencia", "=", "plan_secuencia_didacticas.id_secuencia")
            //->join("plan_sub_sesion", "plan_sub_sesion.id_secuencia", "=", "plan_estra_sesion.id_secuencia")
            ->join("plan_encabezado", "plan_encabezado.id_encabezado", "=", "plan_secuencia_didacticas.id_encabezado")
            //->join("plan_subtemas", "plan_subtemas.id_subtema", "=", "plan_sub_sesion.id_subtema")
            ->join("plan_unidades", "plan_unidades.id_unidad", "=", "plan_secuencia_didacticas.id_unidad")
            ->where("plan_unidades.id_temario", $id_temario)
            ->where("plan_encabezado.id_periodo", $id_periodo)
            ->where("plan_encabezado.id_carrera", $id_carrera)
            ->where("plan_encabezado.grupo", $grupo)
            ->where("plan_encabezado.id_personal", $id_persona)
            ->select(
                "plan_secuencia_didacticas.fecha_sesion",
                "plan_unidades.numero as unidad",
                "plan_secuencia_didacticas.id_secuencia",
                "plan_encabezado.id_encabezado",
            // ejemplo: seleccionar nombre_producto de plan_prod_sesion o nombre_evento de plan_eventos_sesion
            // DB::raw("COALESCE(plan_prod_sesion.nombre_producto, plan_eventos_sesion.nombre_evento) as nombre_sesion")
            )
            ->orderBy("fecha_sesion", "asc")
            ->distinct()
            ->get()
            ->groupBy("unidad");

        //dd($fechas);

        return $fechas;
    }


    protected function subtemas_sesion($id_temario, $id_periodo, $id_carrera, $grupo){
        $ses = Planeaciones\PlanSecuenciaDidactica::join("plan_prod_sesion", "plan_prod_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_estra_sesion", "plan_estra_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_sub_sesion", "plan_sub_sesion.id_secuencia", "plan_estra_sesion.id_secuencia")
            ->join("plan_encabezado", "plan_encabezado.id_encabezado", "plan_secuencia_didacticas.id_encabezado")
            ->join("plan_factores", "plan_factores.id_factor", "plan_prod_sesion.id_productos")
            ->join("plan_estrategias", "plan_estrategias.id_estrategia", "plan_estra_sesion.id_estrategia")
            ->join("plan_subtemas", "plan_subtemas.id_subtema", "plan_sub_sesion.id_subtema")
            ->join("plan_unidades", "plan_unidades.id_unidad", "plan_subtemas.id_unidad")
            ->where("plan_unidades.id_temario", $id_temario)
            ->where("plan_encabezado.id_periodo", $id_periodo)
            ->where("plan_encabezado.id_carrera", $id_carrera)
            ->where("plan_encabezado.grupo", $grupo)
            ->select("plan_secuencia_didacticas.id_secuencia",  "plan_unidades.competencia","plan_subtemas.descripcion as subtema" ,"plan_unidades.numero as unidad" , "plan_secuencia_didacticas.fecha_sesion")
            ->orderBy('fecha_sesion', 'asc')
            ->distinct()->get()->groupBy('unidad');
        return $ses;
    }
    protected function eventos_sesion($id_temario, $id_periodo, $id_carrera, $grupo)
    {
        $ses = Planeaciones\PlanSecuenciaDidactica::join("plan_prod_sesion", "plan_prod_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_estra_sesion", "plan_estra_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_sub_sesion", "plan_sub_sesion.id_secuencia", "plan_estra_sesion.id_secuencia")
            ->join("plan_eventos_sesion", "plan_eventos_sesion.id_secuencia", "plan_sub_sesion.id_secuencia")
            ->join("plan_encabezado", "plan_encabezado.id_encabezado", "plan_secuencia_didacticas.id_encabezado")
            ->join("plan_factores", "plan_factores.id_factor", "plan_prod_sesion.id_productos")
            ->join("plan_estrategias", "plan_estrategias.id_estrategia", "plan_estra_sesion.id_estrategia")
            ->join("plan_subtemas", "plan_subtemas.id_subtema", "plan_sub_sesion.id_subtema")
            ->join("plan_eventos", "plan_eventos.id_evento", "plan_eventos_sesion.id_evento")
            ->join("plan_unidades", "plan_unidades.id_unidad", "plan_subtemas.id_unidad")
            ->where("plan_unidades.id_temario", $id_temario)
            ->where("plan_encabezado.id_periodo", $id_periodo)
            ->where("plan_encabezado.id_carrera", $id_carrera)
            ->where("plan_encabezado.grupo", $grupo)
            ->select("plan_secuencia_didacticas.id_secuencia", "plan_unidades.competencia", "plan_eventos.descripcion as eventos", "plan_unidades.numero as unidad", "plan_secuencia_didacticas.fecha_sesion","plan_eventos_sesion.id_evento")
            ->orderBy('fecha_sesion', 'asc')
            ->distinct()
            ->get()
            ->groupBy('unidad');
        return $ses;


    }
    protected function productos_sesion($id_temario, $id_periodo, $id_carrera, $grupo){
        $ses = PlanSecuenciaDidactica::join("plan_prod_sesion", "plan_prod_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_estra_sesion", "plan_estra_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_sub_sesion", "plan_sub_sesion.id_secuencia", "plan_estra_sesion.id_secuencia")
            ->join("plan_encabezado", "plan_encabezado.id_encabezado", "plan_secuencia_didacticas.id_encabezado")
            ->join("plan_factores", "plan_factores.id_factor", "plan_prod_sesion.id_productos")
            ->join("plan_estrategias", "plan_estrategias.id_estrategia", "plan_estra_sesion.id_estrategia")
            ->join("plan_subtemas", "plan_subtemas.id_subtema", "plan_sub_sesion.id_subtema")
            ->join("plan_unidades", "plan_unidades.id_unidad", "plan_subtemas.id_unidad")
            ->where("plan_unidades.id_temario", $id_temario)
            ->where("plan_encabezado.id_periodo", $id_periodo)
            ->where("plan_encabezado.id_carrera", $id_carrera)
            ->where("plan_encabezado.grupo", $grupo)
            ->select("plan_secuencia_didacticas.id_secuencia", "plan_factores.desc_factor as producto", "plan_secuencia_didacticas.fecha_sesion" ,"plan_unidades.numero as unidad" )
            ->orderBy('fecha_sesion', 'asc')

            ->distinct()->get()->groupBy('unidad');
        return $ses;
    }
    protected function estrategias_sesion($id_temario, $id_periodo, $id_carrera, $grupo){
        $ses = Planeaciones\PlanSecuenciaDidactica::join("plan_prod_sesion", "plan_prod_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_estra_sesion", "plan_estra_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_sub_sesion", "plan_sub_sesion.id_secuencia", "plan_estra_sesion.id_secuencia")
            ->join("plan_encabezado", "plan_encabezado.id_encabezado", "plan_secuencia_didacticas.id_encabezado")
            ->join("plan_factores", "plan_factores.id_factor", "plan_prod_sesion.id_productos")
            ->join("plan_estrategias", "plan_estrategias.id_estrategia", "plan_estra_sesion.id_estrategia")
            ->join("plan_subtemas", "plan_subtemas.id_subtema", "plan_sub_sesion.id_subtema")
            ->join("plan_unidades", "plan_unidades.id_unidad", "plan_subtemas.id_unidad")
            ->where("plan_unidades.id_temario", $id_temario)
            ->where("plan_encabezado.id_periodo", $id_periodo)
            ->where("plan_encabezado.id_carrera", $id_carrera)
            ->where("plan_encabezado.grupo", $grupo)
            ->select("plan_secuencia_didacticas.id_secuencia","plan_unidades.numero as unidad", "plan_estrategias.estrategias", "plan_secuencia_didacticas.fecha_sesion")

            ->distinct()->get()->groupBy('unidad');

        return $ses;
    }
    protected function subtemas_sesion_ID($id_temario, $id_periodo, $id_carrera, $grupo, $id_unidad, $id_encabezado=null){
        $ses = Planeaciones\PlanSecuenciaDidactica::join("plan_prod_sesion", "plan_prod_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_estra_sesion", "plan_estra_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_sub_sesion", "plan_sub_sesion.id_secuencia", "plan_estra_sesion.id_secuencia")
            ->join("plan_encabezado", "plan_encabezado.id_encabezado", "plan_secuencia_didacticas.id_encabezado")
            ->join("plan_factores", "plan_factores.id_factor", "plan_prod_sesion.id_productos")
            ->join("plan_estrategias", "plan_estrategias.id_estrategia", "plan_estra_sesion.id_estrategia")
            ->join("plan_subtemas", "plan_subtemas.id_subtema", "plan_sub_sesion.id_subtema")
            ->join("plan_unidades", "plan_unidades.id_unidad", "plan_subtemas.id_unidad")
            ->when($id_periodo, function($query, $id_encabezado) {
                return $query->where("plan_encabezado.id_encabezado",$id_encabezado);
            })
            ->where("plan_unidades.id_temario", $id_temario)
            ->where("plan_encabezado.id_periodo", $id_periodo)
            ->where("plan_encabezado.id_carrera", $id_carrera)
            ->where("plan_encabezado.grupo", $grupo)
            ->where("plan_subtemas.id_unidad", $id_unidad)
            ->select("plan_subtemas.descripcion as subtema")
            ->distinct()->get();
        return $ses;
    }
    protected function productos_sesion_ID($id_temario, $id_periodo, $id_carrera, $grupo, $id_unidad){
        $ses = PlanSecuenciaDidactica::join("plan_prod_sesion", "plan_prod_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_estra_sesion", "plan_estra_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_sub_sesion", "plan_sub_sesion.id_secuencia", "plan_estra_sesion.id_secuencia")
            ->join("plan_encabezado", "plan_encabezado.id_encabezado", "plan_secuencia_didacticas.id_encabezado")
            ->join("plan_factores", "plan_factores.id_factor", "plan_prod_sesion.id_productos")
            ->join("plan_estrategias", "plan_estrategias.id_estrategia", "plan_estra_sesion.id_estrategia")
            ->join("plan_subtemas", "plan_subtemas.id_subtema", "plan_sub_sesion.id_subtema")
            ->join("plan_unidades", "plan_unidades.id_unidad", "plan_subtemas.id_unidad")
            ->where("plan_unidades.id_temario", $id_temario)
            ->where("plan_encabezado.id_periodo", $id_periodo)
            ->where("plan_encabezado.id_carrera", $id_carrera)
            ->where("plan_encabezado.grupo", $grupo)
            ->where("plan_subtemas.id_unidad", $id_unidad)
            ->select( "plan_factores.desc_factor as producto")

            ->distinct()->get();
        return $ses;
    }
    protected function eventos_sesion_ID($id_temario, $id_periodo, $id_carrera, $grupo, $id_unidad){
        $ses = PlanSecuenciaDidactica::join("plan_prod_sesion", "plan_prod_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_estra_sesion", "plan_estra_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_sub_sesion", "plan_sub_sesion.id_secuencia", "plan_estra_sesion.id_secuencia")
            ->join("plan_eventos_sesion", "plan_eventos_sesion.id_secuencia", "plan_sub_sesion.id_secuencia")
            ->join("plan_encabezado", "plan_encabezado.id_encabezado", "plan_secuencia_didacticas.id_encabezado")
            ->join("plan_factores", "plan_factores.id_factor", "plan_prod_sesion.id_productos")
            ->join("plan_estrategias", "plan_estrategias.id_estrategia", "plan_estra_sesion.id_estrategia")
            ->join("plan_subtemas", "plan_subtemas.id_subtema", "plan_sub_sesion.id_subtema")
            ->join("plan_eventos", "plan_eventos.id_evento", "plan_eventos_sesion.id_evento")
            ->join("plan_unidades", "plan_unidades.id_unidad", "plan_subtemas.id_unidad")

            ->where("plan_unidades.id_temario", $id_temario)
            ->where("plan_encabezado.id_periodo", $id_periodo)
            ->where("plan_encabezado.id_carrera", $id_carrera)
            ->where("plan_encabezado.grupo", $grupo)
            ->where("plan_subtemas.id_unidad", $id_unidad)
            ->select( "plan_eventos.descripcion as eventos")

            ->distinct()->get();
        return $ses;
    }
    protected function productosPorUnidad($id_unidad, $id_encabezado)
    {
        $productos = PlanSecuenciaDidactica::join('plan_prod_sesion', 'plan_prod_sesion.id_secuencia', 'plan_secuencia_didacticas.id_secuencia')
            ->join('plan_subtemas', 'plan_subtemas.id_subtema', 'plan_prod_sesion.id_subtema')
            ->join('plan_unidades', 'plan_unidades.id_unidad', 'plan_subtemas.id_unidad')
            ->where('plan_unidades.id_unidad', $id_unidad)
            ->where('plan_secuencia_didacticas.id_encabezado', $id_encabezado)
            ->select('plan_prod_sesion.id_producto', 'plan_prod_sesion.descripcion as producto')
            ->distinct()
            ->get();

        return $productos;
    }

    protected function estrategias_sesion_ID($id_temario, $id_periodo, $id_carrera, $grupo, $id_unidad){
        $ses = Planeaciones\PlanSecuenciaDidactica::join("plan_prod_sesion", "plan_prod_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_estra_sesion", "plan_estra_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_sub_sesion", "plan_sub_sesion.id_secuencia", "plan_estra_sesion.id_secuencia")
            ->join("plan_encabezado", "plan_encabezado.id_encabezado", "plan_secuencia_didacticas.id_encabezado")
            ->join("plan_factores", "plan_factores.id_factor", "plan_prod_sesion.id_productos")
            ->join("plan_estrategias", "plan_estrategias.id_estrategia", "plan_estra_sesion.id_estrategia")
            ->join("plan_subtemas", "plan_subtemas.id_subtema", "plan_sub_sesion.id_subtema")
            ->join("plan_unidades", "plan_unidades.id_unidad", "plan_subtemas.id_unidad")
            ->where("plan_unidades.id_temario", $id_temario)
            ->where("plan_encabezado.id_periodo", $id_periodo)
            ->where("plan_encabezado.id_carrera", $id_carrera)
            ->where("plan_encabezado.grupo", $grupo)
            ->where("plan_subtemas.id_unidad", $id_unidad)
            ->select("plan_estrategias.estrategias")
            ->distinct()->get();
        return $ses;
    }
    protected function proyectoPractica($id_temario, $grupo, $id_encabezado){
        $pp = PlanProyectoPractica::join("plan_unidades", "plan_unidades.id_unidad", "plan_proyecto_practicas.id_unidad")
            ->select("plan_proyecto_practicas.id_plan_proyecto_practica",
                "plan_unidades.numero",
                "plan_unidades.nombre",
                "plan_proyecto_practicas.id_unidad",
                "plan_unidades.competencia as competenciaU",
                "plan_proyecto_practicas.grupo",
                "plan_proyecto_practicas.Descripcion_p",)
            ->where("plan_unidades.id_temario", $id_temario)
            ->where("plan_proyecto_practicas.grupo", $grupo)
            ->where("plan_proyecto_practicas.id_encabezado", $id_encabezado)
            ->get()->groupBy('id_unidad');
        return $pp;
    }
    protected function contenidoTabla($id_temario, $grupo){
        $tabla = plan_sistema_evaluacion::join("plan_unidades", "plan_unidades.id_unidad", "plan_sistema_evaluacion.id_unidad")
            ->select("plan_sistema_evaluacion.id_sistema_evaluacion",
                "plan_unidades.numero",
                "plan_unidades.competencia as competenciaG",
                "plan_sistema_evaluacion.id_unidad",
                "plan_sistema_evaluacion.id_factor",
                "plan_sistema_evaluacion.id_encabezado",
                "plan_sistema_evaluacion.ponderacion")
            ->where("plan_unidades.id_temario", $id_temario)
            ->get();

        return $tabla;

    }



    protected function fecha_eva($id_temario, $grupo){
        $tabla = PlanControlAdmin::join("plan_unidades", "plan_unidades.id_unidad", "plan_control_admins.id_unidad")
            ->select("plan_control_admins.id_control_admin",
                "plan_control_admins.id_unidad",
                "plan_control_admins.fecha_evaluacion",
                "plan_control_admins.fecha_revision",
                "plan_control_admins.fecha_entrega")
            ->where("plan_unidades.id_temario", $id_temario)
            ->where("plan_control_admins.grupo", $grupo)
            ->get()->groupBy('id_unidad');
        return $tabla;
    }
    protected function fechas_eva($id_temario, $grupo, $id_encabezado){
        //dd($id_encabezado);
        //$plan_encabezado = PlanEncabezado::find($id_encabezado);
        //dd($plan_encabezado);
        $tabla = PlanControlAdmin::join("plan_unidades", "plan_unidades.id_unidad", "plan_control_admins.id_unidad")
            ->where("plan_unidades.id_temario", $id_temario)
            ->where("plan_control_admins.grupo", $grupo)
            ->where("plan_control_admins.id_encabezado", $id_encabezado)
            ->select("plan_control_admins.id_control_admin",
                "plan_unidades.numero",
                "plan_unidades.nombre",
                "plan_control_admins.id_unidad",
                "plan_control_admins.grupo",
                "plan_control_admins.fecha_evaluacion",
                "plan_control_admins.fecha_revision",
                "plan_control_admins.fecha_entrega",
                "plan_control_admins.habilitado")   // Para controlar planear sobre fechas de examenes y revision
            ->orderby('plan_unidades.numero')
            //->groupBy('plan_unidades.id_unidad')
            ->get();
        //dd($tabla);
        return $tabla;
    }

    /*protected function sesiones_planeadas($id_temario,$grupo)
    {
        $planEncabezado = PlanEncabezado::firstOrCreate([
            'id_carrera' => session('id_carrera'),
            'id_periodo' => session('id_periodo'),
            'id_temario' => $id_temario,
            'grupo' => $grupo,
            'id_personal' =>  session('id_docente')
        ]);
        $temario = PlanTemario::findOrFail($id_temario);
        $periodo = session('id_periodo');
        $unidades = PlanUnidade::where('id_temario', $id_temario)
            ->get();
        $id_materia = $temario->id_materia;
        $plan_encabezado = $planEncabezado->id_encabezado;

        $unidades->map(function ($unidad) use ($id_temario, $grupo, $plan_encabezado) {
            $unidad->load('controlAdmin');
            $sesiones = PlanSecuenciaDidactica::select(
                'plan_secuencia_didacticas.fecha_sesion',
                'plan_subtemas.descripcion as subtema_descripcion',
                'plan_estrategias.estrategias',
                'plan_factores.desc_factor as producto_descripcion',
                'plan_secuencia_didacticas.horas_teoria',
                'plan_secuencia_didacticas.horas_practica',
                'plan_secuencia_didacticas.id_secuencia'
            )
                ->join('plan_encabezado', 'plan_secuencia_didacticas.id_encabezado', '=', 'plan_encabezado.id_encabezado')
                ->join('plan_temarios', 'plan_encabezado.id_temario', '=', 'plan_temarios.id_temario')
                ->join('plan_sub_sesion', 'plan_sub_sesion.id_secuencia', '=', 'plan_secuencia_didacticas.id_secuencia')
                ->join('plan_subtemas', 'plan_sub_sesion.id_subtema', '=', 'plan_subtemas.id_subtema')
                ->join('plan_estra_sesion', 'plan_estra_sesion.id_secuencia', '=', 'plan_secuencia_didacticas.id_secuencia')
                ->join('plan_estrategias', 'plan_estra_sesion.id_estrategia', '=', 'plan_estrategias.id_estrategia')
                ->join('plan_prod_sesion', 'plan_prod_sesion.id_secuencia', '=', 'plan_secuencia_didacticas.id_secuencia')
                ->join('plan_factores', 'plan_prod_sesion.id_productos', '=', 'plan_factores.id_factor')
                ->join('gnral_materias', 'plan_temarios.id_materia', '=', 'gnral_materias.id_materia')
                ->join('plan_unidades', 'plan_unidades.id_unidad', '=', 'plan_subtemas.id_unidad')
                ->where('plan_encabezado.id_encabezado', $plan_encabezado)
                ->where('plan_subtemas.id_unidad', $unidad->id_unidad)
                ->get();

            //$unidad->sesiones = $sesiones;
            $unidad->fecha_evaluacion = $unidad->controlAdmin->fecha_evaluacion ?? null;
            return $unidad;
        });


    }*/

    public static function obtenerEstadisticas($periodo, $temario, $grupo)
    {

        return DB::table('eva_carga_academica AS e')
            ->join('gnral_alumnos AS a', 'e.id_alumno', '=', 'a.id_alumno')
            ->leftJoin('eva_validacion_de_cargas AS v', function($join) {
                $join->on('e.id_alumno', '=', 'v.id_alumno')
                    ->on('e.id_periodo', '=', 'v.id_periodo');
            })
            ->where('e.id_periodo', $periodo)
            ->where('e.id_status_materia', 1)
            ->where('e.id_materia', $temario->id_materia)
            ->where('e.grupo', $grupo)
            ->whereNotExists(function($query) {
                $query->select(DB::raw(1))
                    ->from('eva_validacion_de_cargas AS v')
                    ->whereColumn('v.id_alumno', 'e.id_alumno')
                    ->whereColumn('v.id_periodo', 'e.id_periodo')
                    ->where('v.estado_validacion', 8); // Excluir Duales
            })
            ->selectRaw('COUNT(*) AS total_alumnos')
            ->selectRaw("COUNT(CASE WHEN a.genero = 'M' THEN 1 END) AS estudiantes_hombres")
            ->selectRaw("COUNT(CASE WHEN a.genero = 'F' THEN 1 END) AS estudiantes_mujeres")
            ->selectRaw("COUNT(CASE WHEN e.id_tipo_curso = 2 THEN 1 END) AS estudiantes_repeticion")
            ->selectRaw("COUNT(CASE WHEN e.id_tipo_curso = 3 THEN 1 END) AS estudiantes_especial")
            ->selectRaw("COUNT(CASE WHEN a.discapacidad = 2 THEN 1 END) AS estudiantes_discapacidad")
            ->selectRaw("COUNT(CASE WHEN v.estado_validacion = 1 THEN 1 END) AS validaciones_aprobadas")
            ->selectRaw("COUNT(CASE WHEN v.estado_validacion = 2 THEN 1 END) AS validaciones_rechazadas")
            ->first();
    }


    public static function getUnidadesWithSesiones($id_temario, $grupo, $plan_encabezado)
    {
        /*
         * 1. Cargar todas las unidades y su control administrativo en una sola carga.
         * Antes se hacía $unidad->load('controlAdmin') por cada unidad.
         */
        $unidades = PlanUnidade::with(['controlAdmin' => function ($query) use ($plan_encabezado) {
            $query->where('id_encabezado', $plan_encabezado);
        }])
            ->where('id_temario', $id_temario)
            ->get();

        if ($unidades->isEmpty()) {
            return $unidades;
        }

        $idsUnidades = $unidades->pluck('id_unidad')->values();

        /*
         * 2. Cargar sesiones asociadas a subtemas en una sola consulta.
         * Antes se hacía una consulta por cada unidad.
         */
        $sesionesSubtemas = PlanSecuenciaDidactica::from('plan_secuencia_didacticas')
            ->select(
                'plan_subtemas.id_unidad',
                'plan_secuencia_didacticas.fecha_sesion',
                'plan_subtemas.descripcion as subtema_descripcion',
                DB::raw('NULL as evento_descripcion'),
                'plan_estrategias.estrategias',
                'plan_factores.desc_factor as producto_descripcion',
                'plan_secuencia_didacticas.horas_teoria',
                'plan_secuencia_didacticas.horas_practica',
                'plan_secuencia_didacticas.id_secuencia'
            )
            ->join('plan_sub_sesion', 'plan_sub_sesion.id_secuencia', '=', 'plan_secuencia_didacticas.id_secuencia')
            ->join('plan_subtemas', 'plan_sub_sesion.id_subtema', '=', 'plan_subtemas.id_subtema')
            ->leftJoin('plan_estra_sesion', 'plan_estra_sesion.id_secuencia', '=', 'plan_secuencia_didacticas.id_secuencia')
            ->leftJoin('plan_estrategias', 'plan_estra_sesion.id_estrategia', '=', 'plan_estrategias.id_estrategia')
            ->leftJoin('plan_prod_sesion', 'plan_prod_sesion.id_secuencia', '=', 'plan_secuencia_didacticas.id_secuencia')
            ->leftJoin('plan_factores', 'plan_prod_sesion.id_productos', '=', 'plan_factores.id_factor')
            ->where('plan_secuencia_didacticas.id_encabezado', $plan_encabezado)
            ->whereIn('plan_subtemas.id_unidad', $idsUnidades)
            ->get()
            ->groupBy('id_unidad');

        /*
         * 3. Cargar sesiones asociadas a eventos en una sola consulta.
         * Antes también se hacía una consulta por cada unidad.
         */
        $sesionesEventos = PlanSecuenciaDidactica::from('plan_secuencia_didacticas')
            ->select(
                'plan_eventos_sesion.id_unidad',
                'plan_secuencia_didacticas.fecha_sesion',
                DB::raw('NULL as subtema_descripcion'),
                'plan_eventos.descripcion as evento_descripcion',
                'plan_estrategias.estrategias',
                'plan_factores.desc_factor as producto_descripcion',
                'plan_secuencia_didacticas.horas_teoria',
                'plan_secuencia_didacticas.horas_practica',
                'plan_secuencia_didacticas.id_secuencia'
            )
            ->join('plan_eventos_sesion', 'plan_eventos_sesion.id_secuencia', '=', 'plan_secuencia_didacticas.id_secuencia')
            ->join('plan_eventos', 'plan_eventos_sesion.id_evento', '=', 'plan_eventos.id_evento')
            ->leftJoin('plan_estra_sesion', 'plan_estra_sesion.id_secuencia', '=', 'plan_secuencia_didacticas.id_secuencia')
            ->leftJoin('plan_estrategias', 'plan_estra_sesion.id_estrategia', '=', 'plan_estrategias.id_estrategia')
            ->leftJoin('plan_prod_sesion', 'plan_prod_sesion.id_secuencia', '=', 'plan_secuencia_didacticas.id_secuencia')
            ->leftJoin('plan_factores', 'plan_prod_sesion.id_productos', '=', 'plan_factores.id_factor')
            ->where('plan_secuencia_didacticas.id_encabezado', $plan_encabezado)
            ->whereIn('plan_eventos_sesion.id_unidad', $idsUnidades)
            ->get()
            ->groupBy('id_unidad');

        /*
         * 4. Cargar sesiones que no tengan subtema ni evento.
         * Esto conserva la lógica original de $sesiones_nulas.
         */
        $sesionesNulas = PlanSecuenciaDidactica::from('plan_secuencia_didacticas')
            ->select(
                'plan_secuencia_didacticas.id_unidad',
                'plan_secuencia_didacticas.fecha_sesion',
                DB::raw('NULL as subtema_descripcion'),
                DB::raw('NULL as evento_descripcion'),
                DB::raw('NULL as estrategias'),
                DB::raw('NULL as producto_descripcion'),
                'plan_secuencia_didacticas.horas_teoria',
                'plan_secuencia_didacticas.horas_practica',
                'plan_secuencia_didacticas.id_secuencia'
            )
            ->where('plan_secuencia_didacticas.id_encabezado', $plan_encabezado)
            ->whereIn('plan_secuencia_didacticas.id_unidad', $idsUnidades)
            ->get()
            ->groupBy('id_unidad');

        /*
         * 5. Asignar sesiones a cada unidad.
         * Si una unidad no tiene subtemas ni eventos, se usan las sesiones nulas,
         * igual que hacía el método original.
         */
        $unidades->transform(function ($unidad) use ($sesionesSubtemas, $sesionesEventos, $sesionesNulas) {
            $subtemasUnidad = $sesionesSubtemas->get($unidad->id_unidad, collect());
            $eventosUnidad = $sesionesEventos->get($unidad->id_unidad, collect());

            if ($subtemasUnidad->isEmpty() && $eventosUnidad->isEmpty()) {
                $sesiones = $sesionesNulas->get($unidad->id_unidad, collect());
            } else {
                $sesiones = $subtemasUnidad->concat($eventosUnidad);
            }

            $unidad->sesiones = $sesiones->values();

            /*
             * Compatibilidad con relación hasOne o hasMany.
             */
            $controlAdmin = $unidad->controlAdmin;

            if ($controlAdmin instanceof \Illuminate\Support\Collection) {
                $controlAdmin = $controlAdmin->first();
            }

            $unidad->fecha_evaluacion = optional($controlAdmin)->fecha_evaluacion;
            $unidad->fecha_revision = optional($controlAdmin)->fecha_revision;

            return $unidad;
        });

        return $unidades;
    }


}
