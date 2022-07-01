<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class inv_actividades extends Model
{
    use HasFactory;
    protected $table="inv_actividades";
    protected $primaryKey="id_actividad";
    protected $fillable=['id_protocolo','descripcion','f_inicial','f_final','monto_solicitado'];
}
