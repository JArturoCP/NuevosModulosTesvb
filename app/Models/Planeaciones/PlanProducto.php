<?php

namespace App\Models\Planeaciones;

use Illuminate\Database\Eloquent\Builder;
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
 * @mixin Builder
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
    protected $fillable = ['id_producto', 'descripcion'];
    protected $primaryKey = 'id_producto';
    public $incrementing = false;


}
