<?php

namespace App\Models;

use App\Models\investigacion\InvEstudiante;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\general\GnralPersonal;
use App\Models\general\GnralAlumno;
use App\Models\investigacion\InvInvestigador;
use App\Models\investigacion\InvInvestigadorexterno;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;
    use HasRoles;
    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $table="users";
    //use SoftDeletes;

    protected $fillable = [
        'id',
        'name',
        'email',
        'tipo_usuario',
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
        return $this->hasOne(GnralAlumno::class, 'id_usuario', 'id');
    }


    public function rolesInvestigador(){
        return $this->hasMany(InvInvestigador::class, 'id_usuario', 'id');
    }
    public function rolesEstudiante(){
        return $this->hasMany(InvEstudiante::class, 'id_usuario', 'id');
    }
    public function informacionPersonal(){
        if ($this->tipo_usuario == 1)
            return $this->gnralAlumno();

        return $this->gnralPersonal();
    }

    /**
     * Retorna el investigador si existe con el rol y periodo solicitado
     */
    public function investigador($id_periodo){

        $investigador = InvInvestigador::where('id_usuario',$this->id)->where("id_periodo",$id_periodo)->get();
        //si el usuario no cuenta con un rol de investigador en el periodo en curso crea una instancia de investigador
        //$investigador=null;
        if($investigador == null||count($investigador)==0){
            //dd("ok");
            $investigador = InvInvestigador::create([
                "id_periodo"=>$id_periodo,
                "id_usuario"=>$this->id
            ]);
            //$investigador->id_rol = $id_rol;

            //return $investigador;
//dd($investigador);
        }
        //dd($investigador);
        $investigador = InvInvestigador::where('id_usuario',$this->id)->where("id_periodo",$id_periodo)->get();


        return $investigador;
    }
    public function estudiante($id_periodo){

        $investigador = $this->rolesEstudiante()->where('id_periodo',$id_periodo)->first();

        //si el usuario no cuenta con un rol de investigador en el periodo en curso crea una instancia de investigador
        if($investigador == null){
            $investigador = new InvEstudiante();
            //$investigador->id_rol = $id_rol;
            $investigador->id_periodo = $id_periodo;
            $investigador->id_usuario = $this->id;
            $investigador->save();
        }

        return $investigador;
    }
    /**
     * Retorna arreglo con los elemtos faltantes a registrar
     */
    public function getregistroProtocoloPendienteAttribute()
    {
        $registro = [];

        if($this->rolesInvestigador()->first() != null){

            $protocolos = $this->rolesInvestigador()->where('id_rol',3)->first()->responsableProtocolos;


            foreach($protocolos as $protocolo)
            {
               // dd($protocolo->documento);
                if($protocolo->investigadores->count() == null || $protocolo->productosEsperados->count() == null || $protocolo->documento == null || $protocolo->actividadesPorMesesRegistradas == false)
                {
                    $registro[$protocolo->titulo]['protocolo'] = $protocolo->titulo;

                    if($protocolo->investigadores->count() == null)
                        $registro[$protocolo->titulo]['investigadores'] = 'Investigadores';

                    if($protocolo->productosEsperados->count() == null)
                        $registro[$protocolo->titulo]['productos'] = 'Productos Esperados';

                    if($protocolo->documento == null)
                        $registro[$protocolo->titulo]['documento'] = 'Cargar documento';

                    if($protocolo->actividadesPorMesesRegistradas == false)
                        $registro[$protocolo->titulo]['actividades'] = 'Actividades';
                }
            }
            return $registro;
        }

        return $registro;
    }
}
