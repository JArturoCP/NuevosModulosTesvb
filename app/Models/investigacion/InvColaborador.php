<?php

namespace App\Models\investigacion;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvColaborador extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_colaboradores";
    //id de colaboradores
    protected $primaryKey = 'id_protocoloinv';
    protected $fillable = ['id_protocolo','id_investigador'];

    static $rules = [
        //'id_protocolo' => 'required',
        'id_investigador'=>'required',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_investigador','id');
    }
}
