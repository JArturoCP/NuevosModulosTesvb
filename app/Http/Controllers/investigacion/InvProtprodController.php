<?php

namespace App\Http\Controllers\investigacion;

use App\Models\investigacion\InvProtProd;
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
        $prot=InvProtProd::all();
       return view('investigacion.protprod.index',compact('prot'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('investigacion.protprod.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $datosProt = request()->except('_token');

        InvProtProd::insert($datosProt);
        return redirect()->route('investigacion-jefe-de-departamento-protprod.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InvProtProd  $inv_protprod
     * @return \Illuminate\Http\Response
     */
    public function show(InvProtProd $investigacion_protprod)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InvProtProd  $inv_protprod
     * @return \Illuminate\Http\Response
     */
    public function edit(InvProtProd $investigacion_protprod)
    {
        //
        $investigacion_protprod=InvProtProd::findOrfail($id_protprod);
        return view('investigacion.protprod.edit', compact('protprod'));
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
        $datosProt = request()->except(['_token','_method']);
        InvProtProd::where('id_protprod','=',$id_protprod)->update($datosProt);

        $prot=InvProtProd::all();
        return view('investigacion.protprod.index',compact('prot'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvProtProd  $inv_protprod
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvProtProd $investigacion_protprod)
    {
        //
        $investigacion_protprod->delete();
        return redirect('investigacion-jefe-de-departamento-protprod');
    }
}
