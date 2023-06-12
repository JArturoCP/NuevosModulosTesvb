<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class gnral_ejes extends Model
{
    use HasFactory;

    static $rules = [
        'descripcion' => 'required',
    ];


    protected $fillable = ['id', 'descripcion'];
    protected $primaryKey = 'id';
    public $incrementing = false;



}
