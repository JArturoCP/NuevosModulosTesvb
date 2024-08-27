<?php

namespace App\Models\Planeaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanEstrategia extends Model
{
    use HasFactory;

    static $rules = [
        'estrategias' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['estrategias'];
    protected $primaryKey = 'id_estrategia';
    protected $table = 'plan_estrategias';

    public $incrementing = false;



}
