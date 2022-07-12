<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvInformesprot extends Model
{
    use HasFactory;
    protected $table="inv_informesprots";
    protected $primaryKey = 'id_informeprot';

    public function informe(){
        return $this->belongsTo(InvInforme::class, 'id_informe');
    }
}
