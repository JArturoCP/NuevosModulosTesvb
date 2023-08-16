<?php

namespace App\Models\investigacion;

use App\Models\GnralPeriodo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class inv_horas_propuestas extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_horas_propuestas";
    protected $primaryKey="id_horasP";
    protected $fillable = ['id_investigador','id_periodo','cantidad_horas'];

    static $rules = [
        'id_investigador' => 'required',
        'id_periodo' => 'required',
        'cantidad_horas' => 'required',
    ];

    public function investigador()
    {
        return $this->belongsTo(InvInvestigador::class, 'id_investigador');
    }
    public function periodo()
    {
        return $this->belongsTo(GnralPeriodo::class, 'id_periodo');
    }
}
