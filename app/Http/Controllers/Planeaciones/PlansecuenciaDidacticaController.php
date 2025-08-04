<?php

namespace App\Http\Controllers\Planeaciones;

use App\Http\Controllers\Controller;
use App\Models\Planeaciones\Plan_ejes;
use App\Models\Planeaciones\plan_sistema_evaluacion;
use App\Models\Planeaciones\PlanEncabezado;
use App\Models\Planeaciones\PlanEstraSesion;
use App\Models\Planeaciones\PlanProdSesion;
use App\Models\Planeaciones\PlanSecuenciaDidactica;
use App\Models\Planeaciones\PlanSubSesion;
use App\Models\Planeaciones\PlanUnidade;
use App\Models\Planeaciones\Planeacion;
use App\Models\Planeaciones\PlanTemario;

use DB;
use Illuminate\Http\Request;

class PlansecuenciaDidacticaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id_unidad, $grupo, $id_temario, $id_encabezado)
    {
        session()->put('show_modal', true);
        session()->put('id_unidad', $id_unidad);
        session()->put('grupo', $grupo);
        session()->put('id_temario', $id_temario);

        //dd($id_encabezado);
        $unidad = PlanUnidade::findOrFail($id_unidad);

        $factoresSeleccionados = PlanProdSesion::join('plan_secuencia_didacticas', 'plan_secuencia_didacticas.id_secuencia', '=', 'plan_prod_sesion.id_secuencia')
            ->where('plan_prod_sesion.id_unidad', $id_unidad)
            ->where('plan_secuencia_didacticas.id_encabezado', $id_encabezado)
            ->pluck('id_productos');
        //dd($factoresSeleccionados);


        $ejes = Plan_ejes::with(['factores' => function ($query) use ($factoresSeleccionados) {
            $query->whereIn('id_factor', $factoresSeleccionados);
        }])->get();
        //dd($ejes);


        return redirect()->back()->with(compact('unidad', 'ejes','id_encabezado'));
    }



    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */

    public function store(Request $request)
    {
        // Obtener datos del request
        $id_unidad = $request->input('id_unidad');
        $id_encabezado = $request->input('id_encabezado');
        $ponderacion = $request->input('ponderacion');
        $factores = $request->input('factores', []);

        // Eliminar todos los registros anteriores para el encabezado
        plan_sistema_evaluacion::where('id_unidad', $id_unidad)
            ->where('id_encabezado', $id_encabezado)
            ->delete();

        // Iterar sobre los factores seleccionados y crear nuevos registros
        foreach ($factores as $factor) {
            $valor = $ponderacion[$factor] ?? 0; // Obtener la ponderación o usar 0 si no está definida

            plan_sistema_evaluacion::create([
                'id_factor' => $factor,
                'id_unidad' => $id_unidad,
                'id_encabezado' => $id_encabezado,
                'ponderacion' => $valor,
            ]);
        }

        // Limpiar los criterios guardados de la sesión después de guardar
        session()->forget('criterios_guardados');

        // Redirigir o devolver una respuesta exitosa
        return redirect()->back()->with('success', 'Criterios guardados correctamente.');
    }


    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_unidad, $grupo, $id_encabezado)
    {
        session()->put('show_modal', true);

        $planEncabezado = PlanEncabezado::findOrFail($id_encabezado);
        $ejes = Plan_ejes::all();

        // Obtener criterios guardados para el encabezado
        $criterios_guardados = plan_sistema_evaluacion::where('id_unidad', $id_unidad)
            ->where('id_encabezado', $id_encabezado)
            ->get();

        return redirect()->back()->with(compact('planEncabezado', 'id_unidad', 'grupo', 'criterios_guardados', 'ejes'));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        // Validar los datos si es necesario
        $request->validate([
            'id_unidad' => 'required|integer',
            'id_encabezado' => 'required|integer',
            'factores' => 'required|array',
            'ponderaciones' => 'required|array',
        ]);

        // Obtener los datos del request
        $id_unidad = $request->input('id_unidad');
        $id_encabezado = $request->input('id_encabezado');
        $factores = $request->input('factores', []);
        $ponderaciones = $request->input('ponderaciones', []);

        // Eliminar los criterios previos para esa unidad y encabezado
        plan_sistema_evaluacion::where('id_unidad', $id_unidad)
            ->where('id_encabezado', $id_encabezado)
            ->delete();

        // Guardar los nuevos criterios junto con las ponderaciones
        foreach ($factores as $factor) {
            $ponderacion = $ponderaciones[$factor] ?? 0; // Obtener la ponderación para el factor actual
            plan_sistema_evaluacion::create([
                'id_factor' => $factor,
                'id_unidad' => $id_unidad,
                'id_encabezado' => $id_encabezado,
                'ponderacion' => $ponderacion,
            ]);
        }

        return redirect()->back()->with('success', 'Criterios actualizados correctamente.');
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $id_unidad = $request->input('id_unidad');
        $id_encabezado = $request->input('id_encabezado');

        // Verificar si existe el registro antes de intentar eliminarlo
        $registros = Plan_sistema_evaluacion::where('id_unidad', $id_unidad)
            ->where('id_encabezado', $id_encabezado)
            ->get();

        if ($registros->isEmpty()) {
            return redirect()->back()->with('error', 'No se encontraron registros para eliminar.');
        }

        Plan_sistema_evaluacion::where('id_unidad', $id_unidad)
            ->where('id_encabezado', $id_encabezado)
            ->delete();

        return redirect()->back()->with('success', 'Registros eliminados con éxito.');

    }

    public function destroySesion($id)
    {
        // Eliminar la secuencia didáctica
        $secuencia = PlanSecuenciaDidactica::find($id);

        if (!$secuencia) {
            return redirect()->back()->with('error', 'No se encontró la secuencia para eliminar.');
        }

        $secuencia->delete();

        // Eliminar las relaciones asociadas
        $prodSes = PlanProdSesion::where('id_secuencia', $id)->delete();
        $estraSes = PlanEstraSesion::where('id_secuencia', $id)->delete();
        $subSes = PlanSubSesion::where('id_secuencia', $id)->delete();

        return redirect()->back()->with('success', 'Sesión eliminada correctamente.');
    }
}
