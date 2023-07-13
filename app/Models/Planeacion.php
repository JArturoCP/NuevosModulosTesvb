<?php
namespace App\Models;
use App\Models\PlanTemario;
use App\Models\PlanControlAdmin;
use App\Models\PlanProyectoPractica;
use App\Models\PlanSecuenciaDidactica;
use App\Models\plan_sistema_evaluacion;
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

    protected function fechas_no_laborales($id_docente, $id_periodo, $id_periodo_carrera,$grupo,$id_materia)
    {
       // dd($id_periodo_carrera);


        $grupo = substr($grupo,2,1);
        $Fecha_periodo = GnralPeriodo::select('fecha_inicio', 'fecha_termino')->where('id_periodo', '=', session('id_periodo'))->first();
        $fechaInicioDB = $Fecha_periodo->fecha_inicio;
        $fechaTerminoDB = $Fecha_periodo->fecha_termino;
        $fechas_calificaciones = Plan_Pase_Cal::select('f_inicio', 'f_final')->where('id_periodo', '=', session('id_periodo'))->first();
        $f_final = $fechas_calificaciones->f_final ?? $fechaTerminoDB;

        $Fecha_vacaciones = PlanDiasVacaciones::select('f_inicio','f_final')->where('id_periodo','=', session('id_periodo'))->first();
        $inicio_vacaciones = $Fecha_vacaciones->f_inicio ?? '00-00-0000';
        $final_vacaciones = $Fecha_vacaciones->f_final ?? '00-00-0000';
        $fInicio_vacaciones = Carbon::parse($inicio_vacaciones);
        $fFinal_vacaciones = Carbon::parse($final_vacaciones);

<<<<<<< HEAD

        $vacaciones = PlanDiasVacaciones::select('f_inicio','f_final')->where('id_periodo','=', session('id_periodo'))->first();
        $inicio = $vacaciones->f_inicio ?? '00-00-0000';
        $final = $vacaciones->f_final ?? '00-00-0000';
        $fInicio = Carbon::parse($inicio);
        $fFinal = Carbon::parse($final);
=======
        $periodo_vacaciones = CarbonPeriod::create($fInicio_vacaciones, $fFinal_vacaciones);
        //dd($periodo_vacaciones);
>>>>>>> 392d20ebff5fa654e328e85f4051c74dd99b58c2



        $startDateFormatted = Carbon::createFromFormat('Y-m-d', $fechaInicioDB);
        $startDate = $startDateFormatted->format('d-m-Y');
        $endDateFormatted = Carbon::createFromFormat('Y-m-d', $f_final);
        $endDate = $endDateFormatted->format('d-m-Y');
        //dd($endDate);
        //$startDate = Carbon::createFromFormat('d-m-Y', '01-03-2023');
        //$endDate = Carbon::createFromFormat('d-m-Y', '30-08-2023');

        $noLaborables = collect(PlanDiasNoLaborale::where("id_periodo", $id_periodo)
            ->select("fecha")->get()->pluck("fecha"));


<<<<<<< HEAD
=======

>>>>>>> 392d20ebff5fa654e328e85f4051c74dd99b58c2
        $diasClase = collect(GnralMaterias::join("gnral_materias_perfiles", "gnral_materias_perfiles.id_materia", "gnral_materias.id_materia")
            ->join("gnral_horas_profesores", "gnral_materias_perfiles.id_materia_perfil", "gnral_horas_profesores.id_materia_perfil")
            ->join("hrs_rhps", "hrs_rhps.id_hrs_profesor", "gnral_horas_profesores.id_hrs_profesor")
            ->join("hrs_semanas", "hrs_semanas.id_semana", "hrs_rhps.id_semana")
            ->join("gnral_horarios", "gnral_horarios.id_horario_profesor", "gnral_horas_profesores.id_horario_profesor")
            ->join("gnral_periodo_carreras", "gnral_periodo_carreras.id_periodo_carrera", "gnral_horarios.id_periodo_carrera")

            ->where("gnral_horarios.id_personal", $id_docente)
            ->where("gnral_materias.id_materia", $id_materia)
            ->where("gnral_periodo_carreras.id_periodo", $id_periodo)//24

            ->where("gnral_horas_profesores.grupo", $grupo)
            ->where("gnral_periodo_carreras.id_periodo_carrera", $id_periodo_carrera)//315
            ->select("hrs_semanas.dia")
            ->groupBy("dia")
            ->get()->pluck("dia"));




        $days = collect([]);
        $dateRange = CarbonPeriod::create($startDate, $endDate)->forEach(function (Carbon $date) use ($days, $diasClase, $noLaborables,$periodo_vacaciones) {
           //dd($date);
           // if ($periodo_vacaciones->contains($date)){dd($date);}
            if (!$date->isWeekend() && $diasClase->contains($date->locale('es_ES')->dayName) && !$noLaborables->contains($date->toDateString()) && !$periodo_vacaciones->contains($date))
                $days->push(Carbon::createFromFormat('Y-m-d', $date->toDateString())->format('d-m-Y'));
        });


        return $days;
    }
    protected function actividades_sesion($id_temario, $id_periodo, $id_carrera, $grupo){
        $ses = PlanSecuenciaDidactica::join("plan_prod_sesion", "plan_prod_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_estra_sesion", "plan_estra_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_sub_sesion", "plan_sub_sesion.id_secuencia", "plan_estra_sesion.id_secuencia")
            ->join("plan_encabezado", "plan_encabezado.id_encabezado", "plan_secuencia_didacticas.id_encabezado")
            ->join("plan_productos", "plan_productos.id_producto", "plan_prod_sesion.id_productos")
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
        $ses = PlanSecuenciaDidactica::join("plan_prod_sesion", "plan_prod_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_estra_sesion", "plan_estra_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_sub_sesion", "plan_sub_sesion.id_secuencia", "plan_estra_sesion.id_secuencia")
            ->join("plan_encabezado", "plan_encabezado.id_encabezado", "plan_secuencia_didacticas.id_encabezado")
            ->join("plan_productos", "plan_productos.id_producto", "plan_prod_sesion.id_productos")
            ->join("plan_estrategias", "plan_estrategias.id_estrategia", "plan_estra_sesion.id_estrategia")
            ->join("plan_subtemas", "plan_subtemas.id_subtema", "plan_sub_sesion.id_subtema")
            ->join("plan_unidades", "plan_unidades.id_unidad", "plan_subtemas.id_unidad")
            ->where("plan_unidades.id_temario", $id_temario)
            ->where("plan_encabezado.id_periodo", $id_periodo)
            ->where("plan_encabezado.id_carrera", $id_carrera)
            ->where("plan_encabezado.grupo", $grupo)
            ->select("plan_secuencia_didacticas.id_secuencia","plan_sub_sesion.id_subtema","plan_estra_sesion.id_estrategia","plan_prod_sesion.id_productos","plan_unidades.numero as unidad","plan_subtemas.descripcion as subtema", "plan_estrategias.estrategias", "plan_productos.descripcion as producto", "plan_secuencia_didacticas.horas_teoria", "plan_secuencia_didacticas.horas_practica", "plan_secuencia_didacticas.fecha_sesion", "plan_secuencia_didacticas.numero_sesion")
            ->orderBy('fecha_sesion', 'asc')

            //->get()->groupBy('unidad');
            ->distinct('subtema')->get()->groupBy('unidad');
        return $ses;
    }

    protected function fechas_sesion($id_temario, $id_periodo, $id_carrera, $grupo)
    {



        $fechas = $ses = PlanSecuenciaDidactica::join("plan_prod_sesion", "plan_prod_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_estra_sesion", "plan_estra_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_sub_sesion", "plan_sub_sesion.id_secuencia", "plan_estra_sesion.id_secuencia")
            ->join("plan_encabezado", "plan_encabezado.id_encabezado", "plan_secuencia_didacticas.id_encabezado")
            ->join("plan_productos", "plan_productos.id_producto", "plan_prod_sesion.id_productos")
            ->join("plan_estrategias", "plan_estrategias.id_estrategia", "plan_estra_sesion.id_estrategia")
            ->join("plan_subtemas", "plan_subtemas.id_subtema", "plan_sub_sesion.id_subtema")
            ->join("plan_unidades", "plan_unidades.id_unidad", "plan_subtemas.id_unidad")
            ->where("plan_unidades.id_temario", $id_temario)
            ->where("plan_encabezado.id_periodo", $id_periodo)
            ->where("plan_encabezado.id_carrera", $id_carrera)
            ->where("plan_encabezado.grupo",$grupo)
            ->select("plan_secuencia_didacticas.fecha_sesion" ,"plan_unidades.numero as unidad", "plan_secuencia_didacticas.id_secuencia")
            ->orderBy('fecha_sesion', 'asc')
            ->distinct()
            ->get()
            ->groupBy('unidad');
        return $fechas;

    }

    protected function subtemas_sesion($id_temario, $id_periodo, $id_carrera, $grupo){
        $ses = PlanSecuenciaDidactica::join("plan_prod_sesion", "plan_prod_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_estra_sesion", "plan_estra_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_sub_sesion", "plan_sub_sesion.id_secuencia", "plan_estra_sesion.id_secuencia")
            ->join("plan_encabezado", "plan_encabezado.id_encabezado", "plan_secuencia_didacticas.id_encabezado")
            ->join("plan_productos", "plan_productos.id_producto", "plan_prod_sesion.id_productos")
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
    protected function productos_sesion($id_temario, $id_periodo, $id_carrera, $grupo){
        $ses = PlanSecuenciaDidactica::join("plan_prod_sesion", "plan_prod_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_estra_sesion", "plan_estra_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_sub_sesion", "plan_sub_sesion.id_secuencia", "plan_estra_sesion.id_secuencia")
            ->join("plan_encabezado", "plan_encabezado.id_encabezado", "plan_secuencia_didacticas.id_encabezado")
            ->join("plan_productos", "plan_productos.id_producto", "plan_prod_sesion.id_productos")
            ->join("plan_estrategias", "plan_estrategias.id_estrategia", "plan_estra_sesion.id_estrategia")
            ->join("plan_subtemas", "plan_subtemas.id_subtema", "plan_sub_sesion.id_subtema")
            ->join("plan_unidades", "plan_unidades.id_unidad", "plan_subtemas.id_unidad")
            ->where("plan_unidades.id_temario", $id_temario)
            ->where("plan_encabezado.id_periodo", $id_periodo)
            ->where("plan_encabezado.id_carrera", $id_carrera)
            ->where("plan_encabezado.grupo", $grupo)
            ->select("plan_secuencia_didacticas.id_secuencia", "plan_productos.descripcion as producto", "plan_secuencia_didacticas.fecha_sesion" ,"plan_unidades.numero as unidad" )
            ->orderBy('fecha_sesion', 'asc')

            ->distinct()->get()->groupBy('unidad');
        return $ses;
    }
    protected function estrategias_sesion($id_temario, $id_periodo, $id_carrera, $grupo){
        $ses = PlanSecuenciaDidactica::join("plan_prod_sesion", "plan_prod_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_estra_sesion", "plan_estra_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_sub_sesion", "plan_sub_sesion.id_secuencia", "plan_estra_sesion.id_secuencia")
            ->join("plan_encabezado", "plan_encabezado.id_encabezado", "plan_secuencia_didacticas.id_encabezado")
            ->join("plan_productos", "plan_productos.id_producto", "plan_prod_sesion.id_productos")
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
    protected function subtemas_sesion_ID($id_temario, $id_periodo, $id_carrera, $grupo, $id_unidad){
        $ses = PlanSecuenciaDidactica::join("plan_prod_sesion", "plan_prod_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_estra_sesion", "plan_estra_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_sub_sesion", "plan_sub_sesion.id_secuencia", "plan_estra_sesion.id_secuencia")
            ->join("plan_encabezado", "plan_encabezado.id_encabezado", "plan_secuencia_didacticas.id_encabezado")
            ->join("plan_productos", "plan_productos.id_producto", "plan_prod_sesion.id_productos")
            ->join("plan_estrategias", "plan_estrategias.id_estrategia", "plan_estra_sesion.id_estrategia")
            ->join("plan_subtemas", "plan_subtemas.id_subtema", "plan_sub_sesion.id_subtema")
            ->join("plan_unidades", "plan_unidades.id_unidad", "plan_subtemas.id_unidad")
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
            ->join("plan_productos", "plan_productos.id_producto", "plan_prod_sesion.id_productos")
            ->join("plan_estrategias", "plan_estrategias.id_estrategia", "plan_estra_sesion.id_estrategia")
            ->join("plan_subtemas", "plan_subtemas.id_subtema", "plan_sub_sesion.id_subtema")
            ->join("plan_unidades", "plan_unidades.id_unidad", "plan_subtemas.id_unidad")
            ->where("plan_unidades.id_temario", $id_temario)
            ->where("plan_encabezado.id_periodo", $id_periodo)
            ->where("plan_encabezado.id_carrera", $id_carrera)
            ->where("plan_encabezado.grupo", $grupo)
            ->where("plan_subtemas.id_unidad", $id_unidad)
            ->select( "plan_productos.descripcion as producto")

            ->distinct()->get();
        return $ses;
    }
    protected function estrategias_sesion_ID($id_temario, $id_periodo, $id_carrera, $grupo, $id_unidad){
        $ses = PlanSecuenciaDidactica::join("plan_prod_sesion", "plan_prod_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_estra_sesion", "plan_estra_sesion.id_secuencia", "plan_secuencia_didacticas.id_secuencia")
            ->join("plan_sub_sesion", "plan_sub_sesion.id_secuencia", "plan_estra_sesion.id_secuencia")
            ->join("plan_encabezado", "plan_encabezado.id_encabezado", "plan_secuencia_didacticas.id_encabezado")
            ->join("plan_productos", "plan_productos.id_producto", "plan_prod_sesion.id_productos")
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
    protected function proyectoPractica($id_temario, $grupo){
        $pp = PlanProyectoPractica::join("plan_unidades", "plan_unidades.id_unidad", "plan_proyecto_practicas.id_unidad")
            ->select("plan_proyecto_practicas.id_plan_proyecto_practica",
                "plan_unidades.numero",
                "plan_unidades.nombre",
                "plan_proyecto_practicas.id_unidad",
                "plan_unidades.competencia as competenciaU",
                "plan_proyecto_practicas.grupo",
                "plan_proyecto_practicas.ponderacion")
            ->where("plan_unidades.id_temario", $id_temario)
            ->where("plan_proyecto_practicas.grupo", $grupo)
            ->get()->groupBy('id_unidad');
        return $pp;
    }
    protected function contenidoTabla($id_temario, $grupo){
        $tabla = plan_sistema_evaluacion::join("plan_unidades", "plan_unidades.id_unidad", "plan_sistema_evaluacion.id_unidad")
            ->select("plan_sistema_evaluacion.id_sistema_evaluacion",
                "plan_unidades.numero",
                "plan_unidades.competencia as competenciaG",
                "plan_sistema_evaluacion.id_unidad",
                "plan_sistema_evaluacion.grupo",
                "plan_sistema_evaluacion.id_factor",
                "plan_sistema_evaluacion.ponderacion",
                "plan_sistema_evaluacion.id_eje")
            ->where("plan_unidades.id_temario", $id_temario)
            ->where("plan_sistema_evaluacion.grupo", $grupo)
            ->get()->groupBy('id_unidad');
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
    protected function fechas_eva($id_temario, $grupo){
        $tabla = PlanControlAdmin::join("plan_unidades", "plan_unidades.id_unidad", "plan_control_admins.id_unidad")
            ->select("plan_control_admins.id_control_admin",
                "plan_unidades.numero",
                "plan_unidades.nombre",
                "plan_control_admins.id_unidad",
                "plan_control_admins.fecha_evaluacion",
                "plan_control_admins.fecha_revision",
                "plan_control_admins.fecha_entrega")
            ->where("plan_unidades.id_temario", $id_temario)
            ->where("plan_control_admins.grupo", $grupo)
            ->orderby('numero')
            ->get()->groupBy('id_unidad');
        return $tabla;
    }
}
