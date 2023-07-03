<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\GnralMaterias;
use App\Models\GnralReticula;
use App\Models\PlanEncabezado;
use App\Models\PlanTemario;
use App\Models\PlanUnidade;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use function PHPUnit\Framework\returnValue;

class PlanEncabezadoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    function __construct()
    {
        $this->middleware('permission:ver-Plan_Encabezado|crear-Plan_Encabezado|editar-Plan_Encabezado|borrar-Plan_Encabezado',['only' => ['index']]);
        $this->middleware('permission:crear-Plan_Encabezado', ['only' => ['create','store']]);
        $this->middleware('permission:editar-Plan_Encabezado', ['only' => ['edit','update']]);
        $this->middleware('permission:borrar-Plan_Encabezado', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        $planEncabezados = PlanEncabezado::paginate();
        $planTemarios = PlanTemario::getAll();
        return view('plan-encabezado.index', compact('planEncabezados'
            , 'planTemarios'))
            ->with('i', (request()->input('page', 1) - 1) * $planEncabezados->perPage());
        $planEncabezado = PlanEncabezado::find(id_encabezado);

    }

    public function show()
    {
        return view('plan-encabezado.vista_planeacion');
    }


}
