<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanDiasVacaciones extends Model
{
    use HasFactory;
    protected $fillable = ['f_inicio','f_final','id_periodo'];
    protected $primaryKey = 'id_vacaciones';
    public $incrementing = false;

    public function periodo()
    {
        return $this->belongsTo(GnralPeriodo::class, 'id_periodo');
    }
}
