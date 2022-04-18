<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class inv_protocolos extends Model
{
    use HasFactory;
    protected $table="inv_protocolos";
    protected $primaryKey="id_protocolo";
    protected $fillable=['titulo','resumen','f_inicio','f_fin','id_linea','archivo_pdf','id_investigador','clave_registro'];
}
