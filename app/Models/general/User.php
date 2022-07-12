<?php

namespace App\Models\general;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\general\GnralPersonal;
use App\Models\investigacion\InvInvestigador;


class User extends Model
{
    use HasFactory;

    public function informacionPersonal(){
        return $this->hasOne(GnralPersonal::class, 'tipo_usuario');
    }

    public function investigador(){
        return $this->hasOne(InvInvestigador::class, 'id_usuario');
    }
}
