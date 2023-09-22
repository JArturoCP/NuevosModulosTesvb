<?php

namespace App\Models\investigacion;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvEstadoconv extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_estadoconv";
    protected $primaryKey = 'id_estado';


    public function convocatoria(){
        return $this->hasMany(InvConvocatoria::class, 'id_estado');
    }
    public function convocatorias()
    {
        return $this->hasMany(InvConvocatoria::class, 'id_estado');
    }

}
