<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvProtprod extends Model
{
    use HasFactory;
    
    protected $table="inv_protprod";
    protected $primaryKey = 'id_protprod';
}
