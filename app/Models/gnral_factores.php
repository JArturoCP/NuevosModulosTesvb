<?php

namespace App\Models;

use DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class gnral_factores extends Model
{
    use HasFactory;

    protected $table = 'gnral_factores';
    protected $primaryKey = 'id_factor';
    protected $fillable = ['id_factor','desc_factor','id_eje'];

    public  function  getEjes()
    {
        return $this->hasOne(gnral_ejes::class,'id','id_eje');
    }

}
