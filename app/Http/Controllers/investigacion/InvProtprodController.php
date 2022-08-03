<?php

namespace App\Http\Controllers\investigacion;

use App\Models\investigacion\InvProtProd;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class InvProtProdController extends Controller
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
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(InvProtprod::$rules);

        $datosProt = request()->except('_token', 'mode');

        InvProtprod::insert($datosProt);
        Toastr::success('Producto registrado', 'Exito');

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InvProtProd  $inv_protprod
     * @return \Illuminate\Http\Response
     */
    public function show(InvProtProd $investigacion_g_protprod)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InvProtProd  $inv_protprod
     * @return \Illuminate\Http\Response
     */
    public function edit(InvProtProd $investigacion_g_protprod)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InvProtProd  $inv_protprod
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_protprod)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvProtProd  $inv_protprod
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvProtProd $investigacion_g_protprod)
    {
        $investigacion_g_protprod->delete();
        Toastr::success('Producto eliminado correctamente','Exito');

        return redirect()->back();

    }
}
