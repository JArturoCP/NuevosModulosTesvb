<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvInstitucion extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_instituciones";
    protected $primaryKey="id_institucion";
    protected $fillable=['desc_institucion'];

    static $rules = [
        'desc_institucion' => 'required',
    ];

    public function aspectosInstituciones(){
        return $this->hasMany(InvInstitucion::class, 'id_institucion');
    }
}