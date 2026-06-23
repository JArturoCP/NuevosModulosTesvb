<?php

namespace App\Models\Planeaciones;

use App\Models\GnralMaterias;
use App\Models\GnralReticula;
use App\Models\Planeaciones\Archivo;
use DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanEncabezado extends Model
{
    use HasFactory;

    static $rules = [

        'id_carrera' => 'required',
        'id_periodo' => 'required',
        'id_temario' => 'required',
        'grupo' => 'required',
        'f_inicioPlan' => 'required',
        'f_finPlan' => 'required',
        'descripcion_discapacidad'=>'required'
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $table = 'plan_encabezado';
    protected $fillable = [ 'id_carrera', 'id_periodo', 'id_temario', 'grupo', 'id_personal', 'f_inicioPlan', 'f_finPlan','descripcion_discapacidad'];
    protected $primaryKey = 'id_encabezado';

    protected function getAll($id_reticula)
    {
        $materias = GnralMaterias::join("gnral_reticulas", "gnral_materias.id_reticula", "gnral_reticulas.id_reticula")
            ->where("gnral_reticulas.id_reticula", $id_reticula)
            ->select("gnral_materias.nombre", "gnral_reticulas.clave", "gnral_materias.id_semestre")
            ->get();
        return $materias;
    }




    protected function materias_sem($id_reticula)
    {
        $datos = GnralMaterias::join("gnral_reticulas", "gnral_materias.id_reticula", "gnral_reticulas.id_reticula")
            ->join("gnral_semestres", "gnral_materias.id_semestre", "gnral_semestres.id_semestre")
            ->where("gnral_reticulas.id_reticula", $id_reticula)
            ->select("gnral_semestres.id_semestre", "gnral_semestres.descripcion", "gnral_materias.id_materia",
                "gnral_materias.nombre")
            ->orderBy("gnral_semestres.id_semestre", "asc")
            ->get();
        //plan_encabezado
        //plan_temarios
        return $datos;
    }


    protected function materias_reticula($id_reticula)
    {
        $datos = GnralMaterias::join("gnral_reticulas", "gnral_materias.id_reticula", "gnral_reticulas.id_reticula")
            ->join("gnral_semestres", "gnral_materias.id_semestre", "gnral_semestres.id_semestre")
            ->join("plan_temarios", "gnral_materias.id_materia", "plan_temarios.id_materia")
            ->join("plan_encabezado", "plan_temarios.id_temario", "plan_encabezado.id_temario")
            ->leftJoin("pdfs", "gnral_materias.id_materia", "pdfs.id_materia") // Relación con la tabla 'pdfs'
            ->leftJoin("plan_estados", "pdfs.id_estado", "plan_estados.id_estado") // Relación con la tabla 'plan_estados'
            ->where("gnral_reticulas.id_reticula", $id_reticula)
            ->where("plan_encabezado.id_periodo", session("id_periodo"))
            ->where("plan_encabezado.id_carrera", session("id_carrera"))
            ->select(
                "gnral_semestres.id_semestre",
                "gnral_semestres.descripcion as semestre",
                "gnral_materias.id_materia",
                "gnral_materias.nombre as materia",
                "plan_encabezado.id_encabezado as id_encabezado",  //Cuando agrego este select, se hace un desastre
                "plan_encabezado.grupo",
                "pdfs.id_estado", // Incluimos el id_estado
                "plan_estados.nombre_estado",// Incluimos el nombre del estado
                "pdfs.comentario"
            )
            ->distinct() // Esto asegura que no haya duplicados
            ->orderBy("gnral_semestres.id_semestre", "asc")
            ->get();

// Agrupar por 'grupo'
        $datosAgrupados = $datos->groupBy('grupo');

// Ordenar las claves del grupo de manera numérica
        $datosAgrupados = $datosAgrupados->sortKeys();

        return $datosAgrupados;

    }

    protected function materias_reticula2($id_reticula)
    {
        $datos = GnralMaterias::join("gnral_reticulas", "gnral_materias.id_reticula", "gnral_reticulas.id_reticula")
            ->join("gnral_semestres", "gnral_materias.id_semestre", "gnral_semestres.id_semestre")
            ->join("plan_temarios", "gnral_materias.id_materia", "plan_temarios.id_materia")
            ->join("plan_encabezado", "plan_temarios.id_temario", "plan_encabezado.id_temario")

            /*
             * Docente responsable de la planeación.
             */
            ->leftJoin("gnral_personales as gp", "gp.id_personal", "=", "plan_encabezado.id_personal")

            /*
             * PDF enviado por el docente.
             */
            ->leftJoin("pdfs", "pdfs.id_plan_encabezado", "plan_encabezado.id_encabezado")
            ->leftJoin("plan_estados", "pdfs.id_estado", "plan_estados.id_estado")

            ->where("gnral_reticulas.id_reticula", $id_reticula)
            ->where("plan_encabezado.id_periodo", session("id_periodo"))
            ->where("plan_encabezado.id_carrera", session("id_carrera"))

            ->select(
                "gnral_semestres.id_semestre",
                "gnral_semestres.descripcion as semestre",
                "gnral_materias.id_materia",
                "gnral_materias.nombre as materia",
                "plan_encabezado.id_encabezado as id_encabezado",
                "plan_encabezado.grupo",

                /*
                 * Este campo lo toma la vista como $mat->docente.
                 */
                DB::raw("COALESCE(gp.nombre, 'Docente no disponible') as docente"),

                "pdfs.id_estado",
                "plan_estados.nombre_estado",
                "pdfs.comentario"
            )
            ->distinct()
            ->orderBy("gnral_semestres.id_semestre", "asc")
            ->orderBy("plan_encabezado.grupo", "asc")
            ->orderBy("gnral_materias.nombre", "asc")
            ->get();

        /*
         * Agrupar por grupo, como ya lo hacía tu código original.
         */
        $datosAgrupados = $datos->groupBy('grupo');

        /*
         * Ordenar grupos.
         */
        $datosAgrupados = $datosAgrupados->sortKeys();

        return $datosAgrupados;
    }




    protected function materias_docente($id_reticula)
    {
        $datos = GnralMaterias::join("gnral_reticulas", "gnral_materias.id_reticula",
            "gnral_reticulas.id_reticula")
            ->join("gnral_semestres", "gnral_materias.id_semestre", "gnral_semestres.id_semestre")
            ->where("gnral_reticulas.id_reticula", $id_reticula)
            ->select("gnral_semestres.id_semestre", "gnral_semestres.descripcion", "gnral_materias.id_materia",
                "gnral_materias.nombre")
            ->orderBy("gnral_semestres.id_semestre", "desc")
            ->get();
        return $datos;
    }

    public function temario()
    {
        return $this->belongsTo(PlanTemario::class, 'id_temario');
    }

    public function secuencias()
    {
        return $this->hasMany(PlanSecuenciaDidactica::class, 'id_plan_encabezado');
    }
    public function archivos()
    {
        return $this->hasMany(Archivo::class, 'id_temario');
    }

    public function productosSesion()
    {
        return $this->hasMany(PlanProdSesion::class, 'grupo', 'grupo');
    }

    // En el modelo PlanEncabezado
    public function materiasReticula()
    {
        return $this->hasMany(GnralMaterias::class, 'id_reticula', 'id_temario'); // Ajusta los campos de relación
    }

}
