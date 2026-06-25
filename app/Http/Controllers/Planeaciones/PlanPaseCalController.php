<?php

namespace App\Http\Controllers\Planeaciones;

use App\Http\Controllers\Controller;
use App\Models\GnralPeriodo;
use App\Models\Planeaciones\Plan_Pase_Cal;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PlanPaseCalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $paseCal = Plan_Pase_Cal::all();

        $periodos = GnralPeriodo::orderBy('fecha_inicio', 'asc')->get();

        return view('pase_cal.index', compact('paseCal', 'periodos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $paseCal = new Plan_Pase_Cal();

        $periodos = GnralPeriodo::orderBy('fecha_inicio', 'asc')->get();

        return view('pase_cal.create', compact('paseCal', 'periodos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'f_inicio' => 'required',
            'f_final' => 'required',
            'id_periodo' => 'required|exists:gnral_periodos,id_periodo',
        ], [
            'f_inicio.required' => 'Debe seleccionar la fecha de inicio de pase de calificación.',
            'f_final.required' => 'Debe seleccionar la fecha de fin de pase de calificación.',
            'id_periodo.required' => 'Debe seleccionar un periodo.',
            'id_periodo.exists' => 'El periodo seleccionado no es válido.',
        ]);

        $fechaInicio = $this->normalizarFecha($request->f_inicio);
        $fechaFinal = $this->normalizarFecha($request->f_final);

        if (!$fechaInicio) {
            return redirect()->back()
                ->withErrors(['f_inicio' => 'La fecha de inicio no tiene un formato válido.'])
                ->withInput();
        }

        if (!$fechaFinal) {
            return redirect()->back()
                ->withErrors(['f_final' => 'La fecha de fin no tiene un formato válido.'])
                ->withInput();
        }

        if (Carbon::parse($fechaFinal)->lte(Carbon::parse($fechaInicio))) {
            return redirect()->back()
                ->withErrors(['f_final' => 'La fecha de fin debe ser mayor que la fecha de inicio.'])
                ->withInput();
        }

        Plan_Pase_Cal::create([
            'f_inicio' => $fechaInicio,
            'f_final' => $fechaFinal,
            'id_periodo' => $request->id_periodo,
        ]);

        return redirect()->route('dias_vacaciones.index')
            ->with('successCalificacion', 'Creado Correctamente');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Planeaciones\Plan_Pase_Cal  $plan_Pase_Cal
     * @return \Illuminate\Http\Response
     */
    public function show(Plan_Pase_Cal $plan_Pase_Cal)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id_pase
     * @return \Illuminate\Http\Response
     */
    public function edit($id_pase)
    {
        $plan_Pase_Cal = Plan_Pase_Cal::findOrFail($id_pase);

        $periodos = GnralPeriodo::orderBy('fecha_inicio', 'asc')->get();

        return view('pase_cal.edit', compact('plan_Pase_Cal', 'periodos'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id_pase
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_pase)
    {
        $request->validate([
            'fecha_inicio' => 'required',
            'fecha_final' => 'required',
            'id_periodo' => 'required|exists:gnral_periodos,id_periodo',
        ], [
            'fecha_inicio.required' => 'Debe seleccionar la fecha de inicio de pase de calificación.',
            'fecha_final.required' => 'Debe seleccionar la fecha de fin de pase de calificación.',
            'id_periodo.required' => 'Debe seleccionar un periodo.',
            'id_periodo.exists' => 'El periodo seleccionado no es válido.',
        ]);

        $fechaInicio = $this->normalizarFecha($request->fecha_inicio);
        $fechaFinal = $this->normalizarFecha($request->fecha_final);

        if (!$fechaInicio) {
            return redirect()->back()
                ->withErrors(['fecha_inicio' => 'La fecha de inicio no tiene un formato válido.'])
                ->withInput();
        }

        if (!$fechaFinal) {
            return redirect()->back()
                ->withErrors(['fecha_final' => 'La fecha de fin no tiene un formato válido.'])
                ->withInput();
        }

        if (Carbon::parse($fechaFinal)->lte(Carbon::parse($fechaInicio))) {
            return redirect()->back()
                ->withErrors(['fecha_final' => 'La fecha de fin debe ser mayor que la fecha de inicio.'])
                ->withInput();
        }

        $plan_Pase_Cal = Plan_Pase_Cal::findOrFail($id_pase);
        $plan_Pase_Cal->f_inicio = $fechaInicio;
        $plan_Pase_Cal->f_final = $fechaFinal;
        $plan_Pase_Cal->id_periodo = $request->id_periodo;
        $plan_Pase_Cal->save();

        return redirect()->route('dias_vacaciones.index')
            ->with('successCalificacion', 'Actualizado Correctamente');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id_pase
     * @return \Illuminate\Http\Response
     */
    public function destroy($id_pase)
    {
        $paseCal = Plan_Pase_Cal::findOrFail($id_pase);
        $paseCal->delete();

        return redirect()->route('dias_vacaciones.index')
            ->with('successCalificacion', 'Eliminado Correctamente');
    }

    /**
     * Normaliza fechas recibidas desde los formularios.
     *
     * Soporta:
     * - YYYY-MM-DD
     * - YYYY/MM/DD
     * - DD/MM/YYYY
     * - DD-MM-YYYY
     *
     * Siempre regresa YYYY-MM-DD para guardar en MySQL.
     *
     * @param  string|null  $fecha
     * @return string|null
     */
    private function normalizarFecha($fecha)
    {
        if (!$fecha) {
            return null;
        }

        $fecha = trim((string) $fecha);

        if ($fecha === '') {
            return null;
        }

        $formatos = [
            'Y-m-d',
            'Y/m/d',
            'd/m/Y',
            'd-m-Y',
        ];

        foreach ($formatos as $formato) {
            try {
                $carbon = Carbon::createFromFormat('!' . $formato, $fecha);

                if ($carbon && $carbon->format($formato) === $fecha) {
                    return $carbon->format('Y-m-d');
                }
            } catch (\Exception $e) {
                //
            }
        }

        try {
            return Carbon::parse($fecha)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
}
