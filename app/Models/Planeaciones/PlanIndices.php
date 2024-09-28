<?php

namespace App\Models\Planeaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanIndices extends Model
{

    use HasFactory;

    protected $table = 'plan_indices';
    protected $primaryKey = 'id_indice';

    protected $fillable = ['desc_indice', 'id_temario', 'grupo'];
}
