<?php

namespace App\Models\Planeaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class plan_sistema_evaluacion extends Model
{
    use HasFactory;

    protected $fillable = ['id_unidad', 'id_encabezado', 'id_factor', 'ponderacion'];
    protected $primaryKey = 'id_sistema_evaluacion';
    protected $table = 'plan_sistema_evaluacion';

    public static function getFactoresPonderacion($id_unidad, $eje, $encabezado)
    {
        /*
         * Caché en memoria por encabezado.
         * En lugar de consultar por cada unidad/eje, cargamos todos los criterios
         * del encabezado una sola vez y luego filtramos en memoria.
         */
        static $cachePorEncabezado = [];

        if (!isset($cachePorEncabezado[$encabezado])) {
            $criterios = self::query()
                ->from('plan_sistema_evaluacion as se')
                ->join('plan_factores as pf', 'se.id_factor', '=', 'pf.id_factor')
                ->where('se.id_encabezado', $encabezado)
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('plan_prod_sesion as pps')
                        ->whereColumn('pps.id_productos', 'se.id_factor')
                        ->whereNotNull('pps.id_productos');
                })
                ->select(
                    'se.id_unidad',
                    'pf.id_eje',
                    'se.id_factor',
                    'se.ponderacion',
                    'pf.desc_factor'
                )
                ->distinct()
                ->get();

            $cachePorEncabezado[$encabezado] = $criterios->groupBy(function ($item) {
                return $item->id_unidad . '_' . $item->id_eje;
            });
        }

        $key = $id_unidad . '_' . $eje;

        return $cachePorEncabezado[$encabezado]->get($key, collect())->values();
    }
    public function prodSesion()
    {
        return $this->hasMany(PlanProdSesion::class, 'id_productos', 'id_factor');
    }

    public function factor()
    {
        return $this->belongsTo(PlanFactores::class, 'id_factor', 'id_factor');
    }

    public static function getFactoresPonderacionByEncabezadoYUnidad($id_encabezado, $id_unidad)
    {
        return self::join('plan_factores', 'plan_sistema_evaluacion.id_factor', '=', 'plan_factores.id_factor')
            ->join('plan_ejes', 'plan_factores.id_eje', '=', 'plan_ejes.id')
            ->where('plan_sistema_evaluacion.id_encabezado', $id_encabezado)
            ->where('plan_sistema_evaluacion.id_unidad', $id_unidad)
            ->select(
                'plan_sistema_evaluacion.id_unidad',
                'plan_factores.desc_factor',
                'plan_factores.id_factor',
                'plan_ejes.descripcion',
                'plan_sistema_evaluacion.ponderacion',
                'plan_factores.id_eje'
            )
            ->orderBy('plan_sistema_evaluacion.id_unidad')
            ->groupBy(
                'plan_sistema_evaluacion.id_unidad',
                'plan_factores.desc_factor',
                'plan_factores.id_factor',
                'plan_ejes.descripcion',
                'plan_sistema_evaluacion.ponderacion',
                'plan_factores.id_eje'
            )
            ->get();
    }
}
