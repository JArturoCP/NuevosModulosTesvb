<?php

namespace App\Models\Planeaciones;

use App\Models\GnralMaterias;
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
        'id_personal' => 'required',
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
        return $datos;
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
}
