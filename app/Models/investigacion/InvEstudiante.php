<?php

namespace App\Models\investigacion;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvEstudiante extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_investigador_estudiante";
    protected $primaryKey="id_inv_estu";
    protected $fillable=["id_protocolo","id_usuario"];

    static $rules = [
        //'id_protocolo' => 'required',
        'id_usuario' => 'required',
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'id_usuario','id');
    }
}
