<?php

namespace App\Models;

use DB;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GnralMaterias extends Model
{
    use HasFactory;

    protected $table = 'gnral_materias';
    protected $primaryKey = 'id_materia';
    protected $fillable = ['nombre', 'clave', 'hrs_practicas', 'hrs_teoria',
        'id_reticula', 'id_semestre', 'creditos', 'unidades', 'especial'];

    public static function vista_docente($id_docente, $id_periodo)
    {
        $Vista_docente = GnralHorarios::join("gnral_personales", "gnral_horarios.id_personal", "gnral_personales.id_personal")
            ->join("gnral_periodo_carreras", "gnral_horarios.id_periodo_carrera", "gnral_periodo_carreras.id_periodo_carrera")
            ->join("gnral_carreras", "gnral_periodo_carreras.id_carrera", "gnral_carreras.id_carrera")
            ->join("gnral_periodos", "gnral_periodo_carreras.id_periodo", "gnral_periodos.id_periodo")
            ->where("gnral_horarios.id_personal", $id_docente)
            ->where("gnral_periodos.id_periodo", $id_periodo)
            ->select("gnral_personales.nombre", "gnral_carreras.nombre as carrera", "gnral_periodos.periodo", "gnral_carreras.id_carrera")
            ->get();
        return $Vista_docente;

    }

    public static function vista_docentes($id_docente, $id_periodo)
    {
        return GnralHorarios::join("gnral_personales", "gnral_horarios.id_personal", "gnral_personales.id_personal")
            ->join("gnral_periodo_carreras", "gnral_horarios.id_periodo_carrera", "gnral_periodo_carreras.id_periodo_carrera")
            ->join("gnral_carreras", "gnral_periodo_carreras.id_carrera", "gnral_carreras.id_carrera")
            ->join("gnral_periodos", "gnral_periodo_carreras.id_periodo", "gnral_periodos.id_periodo")
            ->where("gnral_horarios.id_personal", $id_docente)
            ->where("gnral_periodos.id_periodo", $id_periodo)
            ->select("gnral_personales.nombre", "gnral_carreras.nombre as carrera", "gnral_periodos.periodo", "gnral_carreras.id_carrera")
            ->first(); // Cambia get() por first()
    }


    public static function materias_carrera($id_docente, $id_periodo)
    {
        /*
         * 1. Obtener las carreras donde el docente tiene materias en el periodo.
         * Se agregan id_docente e id_periodo porque el código original los usaba
         * dentro del map(), pero no los seleccionaba.
         */
        $carreras = DB::table('gnral_horarios as h')
            ->join('gnral_periodo_carreras as pc', 'pc.id_periodo_carrera', '=', 'h.id_periodo_carrera')
            ->join('gnral_carreras as c', 'c.id_carrera', '=', 'pc.id_carrera')
            ->where('h.id_personal', $id_docente)
            ->where('pc.id_periodo', $id_periodo)
            ->select(
                'h.id_personal as id_docente',
                'pc.id_periodo',
                'c.nombre as carrera',
                'c.id_carrera'
            )
            ->distinct()
            ->get();

        if ($carreras->isEmpty()) {
            return $carreras;
        }

        /*
         * 2. Obtener todas las materias de todas las carreras encontradas
         * en una sola consulta.
         */
        $idsCarreras = $carreras->pluck('id_carrera')->unique()->values();

        $materias = DB::table('gnral_horarios as h')
            ->join('gnral_periodo_carreras as pc', 'pc.id_periodo_carrera', '=', 'h.id_periodo_carrera')
            ->join('gnral_horas_profesores as hp', 'hp.id_horario_profesor', '=', 'h.id_horario_profesor')
            ->join('gnral_materias_perfiles as mp', 'mp.id_materia_perfil', '=', 'hp.id_materia_perfil')
            ->join('gnral_materias as m', 'm.id_materia', '=', 'mp.id_materia')
            ->join('gnral_reticulas as r', 'r.id_reticula', '=', 'm.id_reticula')
            ->join('plan_temarios as t', 't.id_materia', '=', 'm.id_materia')
            ->where('h.id_personal', $id_docente)
            ->where('pc.id_periodo', $id_periodo)
            ->whereIn('pc.id_carrera', $idsCarreras)
            ->select(
                'm.id_materia',
                'h.id_personal',
                'm.nombre as materia',
                DB::raw('CONCAT(m.id_semestre,"0",hp.grupo) as grupo'),
                'pc.id_periodo',
                't.id_temario',
                'pc.id_carrera'
            )
            ->get()
            ->groupBy('id_carrera');

        /*
         * 3. Mantener la misma estructura de retorno del código original:
         *
         * [
         *     0 => datos de la carrera,
         *     "materias" => colección de materias
         * ]
         */
        return $carreras->map(function ($carrera) use ($materias) {
            $materias_docente = $materias->get($carrera->id_carrera, collect())->values();

            return [
                $carrera,
                'materias' => $materias_docente
            ];
        });
    }
    public static function materias_docente($id_docente, $id_periodo, $id_carrera)
    {
        $materias_docente = DB::table('gnral_horarios as h')
            ->join('gnral_periodo_carreras as pc', 'pc.id_periodo_carrera', '=', 'h.id_periodo_carrera')
            ->join('gnral_horas_profesores as hp', 'hp.id_horario_profesor', '=', 'h.id_horario_profesor')
            ->join('gnral_materias_perfiles as mp', 'mp.id_materia_perfil', '=', 'hp.id_materia_perfil')
            ->join('gnral_materias as m', 'm.id_materia', '=', 'mp.id_materia')
            ->join('gnral_reticulas as r', 'r.id_reticula', '=', 'm.id_reticula')
            ->join('plan_temarios as t', 't.id_materia', '=', 'm.id_materia')
            ->select(
                'h.id_personal',
                'm.nombre as materia',
                DB::raw('CONCAT(m.id_semestre,"0",hp.grupo) as grupo'),
                'r.clave',
                'pc.id_periodo',
                't.id_temario',
                'm.id_materia'
            )
            ->where('h.id_personal', $id_docente)
            ->where('pc.id_carrera', $id_carrera)
            ->where('pc.id_periodo', $id_periodo)
            ->where('r.id_carrera', $id_carrera)
            ->get();

        return $materias_docente;
    }


}
