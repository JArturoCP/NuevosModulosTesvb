<?php

namespace App\Http\Controllers\Investigacion;

use App\Http\Controllers\Controller;
use App\Models\investigacion\InvAsignaInforme;
use App\Models\investigacion\InvComite;
use App\Models\investigacion\InvInforme;
use App\Models\investigacion\InvInvestigador;
use App\Models\investigacion\InvTipoInforme;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class InvAsignarInformeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = InvInforme::query();

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->whereHas('protocolo', function($q) use ($search) {
                    $q->where('titulo', 'like', "%$search%");
                })
                    ->orWhereHas('tipoInforme', function($q) use ($search) {
                        $q->where('descripcion', 'like', "%$search%");
                    })
                    ->orWhereHas('protocolo.investigadorResponsable.user', function($q) use ($search) {
                        $q->where('name', 'like', "%$search%");
                    });
            });
        }

        $informesSinAsignar = $query->whereNotIn("id_informe", InvAsignaInforme::pluck("id_informe"))
            ->get();

        $informesAsignados = InvInforme::whereIn("id_informe", InvAsignaInforme::pluck("id_informe"))
            ->get();

        $comites = InvComite::with('investigador.user')->where('vigencia_fin', '>=', now())->get();

        $tiposInformes = InvTipoInforme::all();

        $investigadorAsignado = InvAsignaInforme::with('comite.investigador.user')->get();

        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
        ];

        return view('investigacion.asignacion-evaluaciones.index', [
            'breadcrumbs' => $breadcrumbs,
            'informesAsignados' => $informesAsignados,
            'informesSinAsignar' => $informesSinAsignar,
            'comites' => $comites,
            'tiposInformes' => $tiposInformes,
            'investigadorAsignado' => $investigadorAsignado,
        ]);

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        //dd($request->all());

        if (is_null($request->id_comite)) {
            Toastr::error('Debes seleccionar un investigador del comité.', 'Error');
            return redirect()->back();
        }

        $request->validate([
            'id_informe' => 'required',
            'id_comite' => 'required',
        ]);

        $comite = InvComite::find($request->id_comite);
        $investigadorAsignado = $comite->investigador->user->name;

        $informe = InvInforme::find($request->id_informe);
        $investigadorResponsable = $informe->protocolo->investigadorResponsable->user->name;
        //$investigadorestudiante = $informe->protocolo->investigadorestudiante->user->name;

        if ($investigadorAsignado === $investigadorResponsable) {
            Toastr::warning('No se puede asignar el informe al mismo investigador responsable', 'Advertencia');
            return redirect()->back();
        }

        $informeAsignado = InvAsignaInforme::where('id_informe', $request->id_informe)
            ->whereNull('id_resultado')
            ->first();

        if (!$informeAsignado) {
            InvAsignaInforme::create([
                'id_informe' => $request->id_informe,
                'id_comite' => $request->id_comite,
                'id_resultado' => null,
                'comentario' => null,
            ]);

            Toastr::success('Informe asignado correctamente', 'Éxito');
        } else {
            Toastr::warning('El informe ya está asignado', 'Advertencia');
        }

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        /*$comites=InvComite::find($id);
        return view('investigacion.asignacion-evaluaciones.index', compact('comites'));*/
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
