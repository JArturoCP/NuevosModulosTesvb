<?php

namespace App\Models\Planeaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanSubtema extends Model
{
    use HasFactory;

    static $rules = [

        'id_unidad' => 'required',
        'descripcion' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */

    protected $fillable = ['id_subtema', 'id_unidad', 'descripcion'];
    protected $primaryKey = 'id_subtema';

    public $incrementing = false;

    protected function getAll()
    {
        return $this::join("plan_unidades", "plan_unidades.id_unidad", "plan_subtemas.id_unidad")->paginate();
    }

    public function unidad()
    {
        return $this->belongsTo(PlanUnidade::class, 'id_unidad');
    }
}
