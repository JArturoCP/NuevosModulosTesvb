<?php

namespace App\Http\Controllers;

use App\Models\PlanProducto;
use Illuminate\Http\Request;

/**
 * Class PlanProductoController
 * @package App\Http\Controllers
 */
class PlanProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $planProductos = PlanProducto::paginate();


        return view('plan-producto.index', compact('planProductos'))
            ->with('i', (request()->input('page', 1) - 1) * $planProductos->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $planProducto = new PlanProducto();
        return view('plan-producto.create', compact('planProducto'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(PlanProducto::$rules); //Investigar validaciones

        $planProducto = PlanProducto::create($request->all());

        return redirect()->route('plan-producto.index')
            ->with('success', 'Producto Esperado Creado Correctamente');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id_productos)
    {
        $planProducto = PlanProducto::find($id_productos);

        return view('plan-producto.show', compact('planProducto'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_producto)
    {
        $planProducto = PlanProducto::find($id_producto);

        return redirect("plan-productos")
            ->with('edit',$planProducto);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  PlanProducto $planProducto
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PlanProducto $planProducto)
    {
        request()->validate(PlanProducto::$rules);

        $planProducto->update($request->all());

        return redirect()->route('plan-producto.index')
            ->with('success', 'Producto Esperado Actualizado Correctamente');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_productos)
    {

        
        $planProducto = PlanProducto::find($id_productos)->delete();

        return redirect()->route('plan-producto.index')
            ->with('success', 'Producto Esperado Eliminado Correctamente');
    }
}
