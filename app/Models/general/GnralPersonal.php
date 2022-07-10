<?php

namespace App\Models\general;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\general\User;

class GnralPersonal extends Model
{
    use HasFactory;
    protected $table="gnral_personales";
    protected $primaryKey="id_personal";

    public function user()
    {
        return $this->belongsTo(User::class, 'id');
    }
}
