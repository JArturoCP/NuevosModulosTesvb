<?php

namespace App\Models\Planeaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanControlAdmin extends Model
{
    use HasFactory;
    protected $fillable = ['id_unidad', 'grupo', 'fecha_evaluacion','fecha_revision', 'fecha_entrega','id_encabezado' ];
    protected $primaryKey = 'id_control_admin';
    protected $table = 'plan_control_admins';

    public function controlAdmin()
    {
        return $this->hasOne(PlanControlAdmin::class, 'id_unidad', 'id_unidad')
            ->where('grupo', $this->grupo); // Filter by the group
    }

}


