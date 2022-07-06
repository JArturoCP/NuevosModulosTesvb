<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvProtocolo extends Model
{
    use HasFactory;
    protected $table="InvProtocolo";
    protected $primaryKey="id_protocolo";
    protected $fillable=['titulo','resumen','f_inicio','f_fin','id_linea','archivo_pdf','id_investigador','clave_registro'];
}
