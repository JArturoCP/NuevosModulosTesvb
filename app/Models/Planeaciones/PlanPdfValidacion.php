<?php

namespace App\Models\Planeaciones;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanPdfValidacion extends Model
{
    use HasFactory;

    protected $table = 'plan_pdf_validaciones';

    protected $fillable = [
        'pdf_id',
        'id_plan_encabezado',
        'id_materia',
        'grupo',
        'estado_anterior',
        'estado_nuevo',
        'comentario',
        'id_usuario',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }

    public static function nombreEstado($estado)
    {
        switch ((int) $estado) {
            case 1:
                return 'Enviada / pendiente';
            case 2:
                return 'Aceptada';
            case 3:
                return 'En corrección';
            case 4:
                return 'Rechazada';
            default:
                return 'Sin estado';
        }
    }
}
