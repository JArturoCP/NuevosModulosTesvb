<?php

namespace App\Models\Planeaciones;

use App\Models\GnralPeriodo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanDiasNoLaborale extends Model
{
    use HasFactory;
    static $rules = [

        'fecha' => 'required',
        'id_periodo' => 'id_periodo'

    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_fecha','fecha','id_periodo'];
    protected $primaryKey = 'id_fecha';

    public $incrementing = false;
    public function periodo()
    {
        return $this->belongsTo(GnralPeriodo::class, 'id_periodo');
    }
    protected function getAll(){

        return $this::join("gnral_periodos","gnral_periodos.id_periodo","plan_dias_no_laborales.id_periodo")->paginate();
    }

}
