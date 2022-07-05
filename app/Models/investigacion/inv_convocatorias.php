<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class inv_convocatorias extends Model
{
    use HasFactory;
    protected $table="inv_convocatorias";
    protected $primaryKey="id_convocatoria";
    protected $fillable=['fecha_inicio','fecha_fin','observaciones','archivo_pdf'];
}
