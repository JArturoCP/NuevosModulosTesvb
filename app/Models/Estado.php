<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estado extends Model
{
    protected $table = 'plan_estados';

    public function pdfs()
    {
        return $this->hasMany(Pdf::class, 'id_estado');
    }

    protected $fillable = ['nombre_estado', 'descripcion'];
}
