<?php

namespace App\Http\Controllers;

use App\Models\inv_protprod;
use Illuminate\Http\Request;

class InvProtprodController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $prot=inv_protprod::all();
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

        inv_protprod::insert($datosProt);
        return redirect()->route('protprod.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\inv_protprod  $inv_protprod
     * @return \Illuminate\Http\Response
     */
    public function show(inv_protprod $protprod)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\inv_protprod  $inv_protprod
     * @return \Illuminate\Http\Response
     */
    public function edit(inv_protprod $protprod)
    {
        //
        $protprod=inv_protprod::findOrfail($id_protprod);

        return view('investigacion.protprod.edit', compact('protprod'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\inv_protprod  $inv_protprod
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_protprod)
    {
        //
        $datosProt = request()->except(['_token','_method']);
        inv_protprod::where('id_protprod','=',$id_protprod)->update($datosProt);

        $prot=inv_protprod::all();
        return view('investigacion.protprod.index',compact('prot'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\inv_protprod  $inv_protprod
     * @return \Illuminate\Http\Response
     */
    public function destroy(inv_protprod $protprod)
    {
        //
        $protprod->delete();
        return redirect('protprod');
    }
}
