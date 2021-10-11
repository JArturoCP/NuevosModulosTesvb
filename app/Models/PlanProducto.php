<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PlanProducto
 *
 * @property $id_productos
 * @property $descripcion
 * @property $created_at
 * @property $updated_at
 *
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class PlanProducto extends Model
{
    
    static $rules = [
		'descripcion' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_productos','descripcion'];
    protected $primaryKey = 'id_productos';

    public $incrementing = false;


}
