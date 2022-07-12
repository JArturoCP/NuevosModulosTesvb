<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class InvAspeval extends Model
{
    use HasFactory;
    protected $table="inv_aspeval";
    protected $primaryKey="id_aspeval";

    public function aspecto(){
        return $this->belongsTo(InvAspecto::class, 'id_aspecto');
    }

    public function valor(){
        return $this->belongsTo(InvValor::class, 'id_valor');
    }

    
}
