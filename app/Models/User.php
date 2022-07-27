<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\general\GnralPersonal;
<<<<<<< HEAD
use App\Models\investigacion\InvInvestigador;
=======
use App\Models\general\GnralAlumno;
use App\Models\investigacion\InvInvestigador;
use App\Models\investigacion\InvInvestigadorexterno;
>>>>>>> dev-investigacion

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function gnralPersonal(){
        return $this->hasOne(GnralPersonal::class, 'tipo_usuario');
    }

    public function gnralAlumno(){
        return $this->hasOne(GnralAlumno::class, 'id_usuario');
    }

    public function investigadorExterno(){
        return $this->hasOne(InvInvestigadorexterno::class, 'tipo_usuario');
    }

    public function rolesInvestigador(){
        return $this->hasMany(InvInvestigador::class, 'id_usuario', 'id');
    }

    public function informacionPersonal(){
        switch ($this->tipo_usuario) {
            case 1:
                return $this->gnralAlumno();
                break;
            case 2:
                return $this->gnralPersonal();
                break;
            case 3:
                return $this->investigadorExterno();
                break;
        }
    }

}
