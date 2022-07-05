<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvRoles extends Model
{
    use HasFactory;
    protected $table = "inv_roles";
    protected $primaryKey ='id_rol';
    
}
