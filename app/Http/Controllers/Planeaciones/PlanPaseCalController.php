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

        $periodos = GnralPeriodo::orderBy('fecha_inicio', 'asc')
            ->get();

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

        $periodos = GnralPeriodo::orderBy('fecha_inicio', 'asc')
            ->get();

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
        /*
         * La vista de "Agregar fechas de calificaciones" envía las fechas
         * en formato dd/mm/yyyy, por eso se valida con date_format:d/m/Y
         * y se convierte a Y-m-d antes de guardar.
         */
        $request->validate([
            'f_inicio' => 'required|date_format:d/m/Y',
            'f_final' => 'required|date_format:d/m/Y|after:f_inicio',
            'id_periodo' => 'required|exists:gnral_periodos,id_periodo',
        ], [
            'f_inicio.required' => 'Debe seleccionar la fecha de inicio de pase de calificación.',
            'f_inicio.date_format' => 'La fecha de inicio no tiene un formato válido.',
            'f_final.required' => 'Debe seleccionar la fecha de fin de pase de calificación.',
            'f_final.date_format' => 'La fecha de fin no tiene un formato válido.',
            'f_final.after' => 'La fecha de fin debe ser mayor que la fecha de inicio.',
            'id_periodo.required' => 'Debe seleccionar un periodo.',
            'id_periodo.exists' => 'El periodo seleccionado no es válido.',
        ]);

        Plan_Pase_Cal::create([
            'f_inicio' => Carbon::createFromFormat('d/m/Y', $request->f_inicio)->format('Y-m-d'),
            'f_final' => Carbon::createFromFormat('d/m/Y', $request->f_final)->format('Y-m-d'),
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
     * @param  \App\Models\Planeaciones\Plan_Pase_Cal  $plan_Pase_Cal
     * @return \Illuminate\Http\Response
     */
    public function edit($id_pase)
    {
        $plan_Pase_Cal = Plan_Pase_Cal::findOrFail($id_pase);

        $periodos = GnralPeriodo::orderBy('fecha_inicio', 'asc')
            ->get();

        return view('pase_cal.edit', compact('plan_Pase_Cal', 'periodos'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Planeaciones\Plan_Pase_Cal  $plan_Pase_Cal
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_pase)
    {
        /*
         * En edición normalmente los inputs type="date" envían Y-m-d.
         * Por eso aquí se valida como date.
         */
        $request->validate([
            'fecha_inicio' => 'required|date',
            'fecha_final' => 'required|date|after:fecha_inicio',
            'id_periodo' => 'required|exists:gnral_periodos,id_periodo',
        ], [
            'fecha_inicio.required' => 'Debe seleccionar la fecha de inicio de pase de calificación.',
            'fecha_inicio.date' => 'La fecha de inicio no es válida.',
            'fecha_final.required' => 'Debe seleccionar la fecha de fin de pase de calificación.',
            'fecha_final.date' => 'La fecha de fin no es válida.',
            'fecha_final.after' => 'La fecha de fin debe ser mayor que la fecha de inicio.',
            'id_periodo.required' => 'Debe seleccionar un periodo.',
            'id_periodo.exists' => 'El periodo seleccionado no es válido.',
        ]);

        $plan_Pase_Cal = Plan_Pase_Cal::findOrFail($id_pase);

        $plan_Pase_Cal->f_inicio = $request->fecha_inicio;
        $plan_Pase_Cal->f_final = $request->fecha_final;
        $plan_Pase_Cal->id_periodo = $request->id_periodo;
        $plan_Pase_Cal->save();

        return redirect()->route('dias_vacaciones.index')
            ->with('successCalificacion', 'Actualizado Correctamente');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Planeaciones\Plan_Pase_Cal  $plan_Pase_Cal
     * @return \Illuminate\Http\Response
     */
    public function destroy($id_pase)
    {
        $paseCal = Plan_Pase_Cal::findOrFail($id_pase);
        $paseCal->delete();

        return redirect()->route('dias_vacaciones.index')
            ->with('successCalificacion', 'Eliminado Correctamente');
    }
}
