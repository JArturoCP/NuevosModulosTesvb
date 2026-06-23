<?php

namespace App\Http\Controllers\Planeaciones;

use App\Http\Controllers\Controller;
use App\Models\Planeaciones\PlanProducto;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Class PlanProductoController
 * @package App\Http\Controllers
 */
class PlanProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    function __construct()
    {
        $this->middleware('permission:Planeacion Ver Plan Producto|Planeacion Crear Producto|Planeacion Editar Producto|Planeacion Borrar Producto', ['only' => ['index']]);
        $this->middleware('permission:Planeacion Crear Plan Producto', ['only' => ['create', 'store']]);
        $this->middleware('permission:Planeacion Editar Plan Producto', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Planeacion Borrar Plan Producto', ['only' => ['destroy']]);
    }

    public function index()
    {
        $planProductos = PlanProducto::paginate(10);

        return view('planeaciones.plan-producto.index', compact('planProductos'))
            ->with('i', (request()->input('page', 1) - 1) * $planProductos->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $planProducto = new PlanProducto();
        return view('planeaciones.plan-producto.create', compact('planProducto'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        request()->validate(PlanProducto::$rules); //Investigar validaciones
        $planProducto = PlanProducto::create($request->all());
        return redirect()->route('plan-productos.index')
            ->with('success', 'Producto Esperado Creado Correctamente');
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function show($id_productos)
    {

        $planProducto = PlanProducto::find($id_productos);
        return redirect("plan-productos")->with('show', $planProducto);
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id_producto)
    {
        $planProducto = PlanProducto::find($id_producto);
        return view('planeaciones.plan-producto.edit', compact('planProducto'));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param PlanProducto $planProducto
     * @return Response
     */
    public function update(Request $request, PlanProducto $planProducto)
    {
        request()->validate(PlanProducto::$rules);
        $planProducto->update($request->all());
        return redirect()->route('plan-productos.index')
            ->with('success', 'Producto Esperado Actualizado Correctamente');
    }

    /**
     * @param int $id
     * @return RedirectResponse
     * @throws Exception
     */
    public function destroy($id_productos)
    {
        $planProducto = PlanProducto::find($id_productos)->delete();
        return redirect()->route('plan-productos.index')
            ->with('success', 'Producto Esperado Eliminado Correctamente');
    }
}
