<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvAsignaInforme extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = "inv_asigna_informes";
    protected $primaryKey = 'id_asigna_informes';
    protected $fillable=['id_informe','id_comite','id_resultado','comentario'];

    public function comite()
    {
        return $this->belongsTo(InvComite::class, 'id_comite');
    }

    public function investigador()
    {
        return $this->belongsTo(InvInvestigador::class, 'id_investigador');
    }

    public function informe()
    {
        return $this->belongsTo(InvInforme::class, 'id_informe');
    }



}
