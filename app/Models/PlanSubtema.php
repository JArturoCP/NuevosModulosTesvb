<?php

namespace App\Models;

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
    
    protected $fillable = ['id_subtemas','id_unidad','descripcion'];
    protected $primaryKey = 'id_subtemas';

    public $incrementing = false;

}
