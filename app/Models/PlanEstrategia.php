<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanEstrategia extends Model
{
    use HasFactory;

    static $rules = [
        'id_tema_sesion' => 'required',
        'estrategias' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_estrategia', 'id_tema_sesion', 'estrategias'];
    protected $primaryKey = 'id_estrategia';

    public $incrementing = false;
}
