<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvProtocolo extends Model
{
    use HasFactory;
    protected $table="inv_protocolos";
    protected $primaryKey="id_protocolo";
    protected $fillable=['titulo','resumen','f_inicio','f_final','id_linea','archivo_pdf','id_investigador','clave_registro'];
}
