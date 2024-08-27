<?php

namespace App\Models\Planeaciones;

use App\Models\GnralPeriodo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan_Pase_Cal extends Model
{
    use HasFactory;

    protected $fillable = ['f_inicio','f_final','id_periodo'];
    protected $primaryKey = 'id_pase';
    protected $table = 'plan_pase_cal';
    public $incrementing = false;

    public function periodo()
    {
        return $this->belongsTo(GnralPeriodo::class, 'id_periodo');
    }
}
