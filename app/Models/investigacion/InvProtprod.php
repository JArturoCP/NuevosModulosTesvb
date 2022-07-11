<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvProtprod extends Model
{
    use HasFactory;
    protected $table="inv_protprod";
    protected $primaryKey = 'id_protprod';

    public function productose()
    {
        return $this->belongsTo(InvProductose::class);
    }

    public function protocolo()
    {
        return $this->belongsTo(InvProtocolo::class);
    }
}
