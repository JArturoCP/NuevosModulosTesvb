<?php

namespace App\Http\Controllers;

use App\Models\general\GnralPeriodoCarrera;
use App\Models\GnralPeriodo;
use App\Models\investigacion\InvConvocatoria;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {

    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $fechaHoy = Carbon::now();

        $anio = $fechaHoy->year;
        $mes = $fechaHoy->month;
        $dia = $fechaHoy->day;

        $fechaFormateada = $fechaHoy->format('Y-m-d');

        /*$convocatorias = InvConvocatoria::with('Estadoconv')
            ->whereDate('fecha_inicio', '<=', now())
            ->select('fecha_inicio', 'fecha_fin')
            ->get();

        $convocatoriaDownload = InvConvocatoria::with('estadoconv')
            ->where('fecha_inicio', '=', $fechaFormateada)
            ->first();*/

        //$fechasInicio = $convocatorias->pluck('fecha_inicio');
        //$fechasFin = $convocatorias->pluck('fecha_fin');

        $hayConvocatoriaAbierta = false;
        $fechaInicioConvocatoriaAbierta = null;
        $fechaFinConvocatoriaAbierta = null;

        /*foreach ($fechasInicio as $fechaInicio) {
            if ($fechaFormateada >= $fechaInicio) {
                $hayConvocatoriaAbierta = true;
                $fechaInicioConvocatoriaAbierta = Carbon::parse($fechaInicio)->format('d-m-Y');
                $fechaFinConvocatoriaAbierta = Carbon::parse($fechasFin->first())->format('d-m-Y');
                break;
            }
        }*/

        //return view('home', compact('hayConvocatoriaAbierta', 'fechaInicioConvocatoriaAbierta', 'fechaFinConvocatoriaAbierta','convocatoriaDownload'));
        return view('home', compact('hayConvocatoriaAbierta', 'fechaInicioConvocatoriaAbierta', 'fechaFinConvocatoriaAbierta'));
    }

    public function seleccionar(Request $request)
    {
	  $request->validate([
            'periodo_id' => 'required|exists:gnral_periodos,id_periodo',
        ]);
        $periodoId = $request->input('periodo_id');
        session(['id_periodo' => $periodoId]);
        $periodo = GnralPeriodo::find($periodoId);
        $periodoNombre = $periodo ? $periodo->periodo : 'Período desconocido';

        $periodo_carrera = GnralPeriodoCarrera::where('id_periodo', $periodoId)
            ->where('id_carrera',session('id_carrera'))->first();
        session(['id_periodo' => $periodoId, 'id_periodo_carrera' => $periodo_carrera ? $periodo_carrera->id_periodo_carrera : 0]);

        Session::save();



        return redirect()->back()->with('success', "Período seleccionado correctamente: $periodoNombre");
    }

}
