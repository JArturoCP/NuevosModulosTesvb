<?php

namespace App\Http\Controllers\investigacion;

use App\Models\invProtprod;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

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
        $prot=invProtprod::all();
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

        invProtprod::insert($datosProt);
        return redirect()->route('protprod.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\invProtprod  $inv_protprod
     * @return \Illuminate\Http\Response
     */
    public function show(invProtprod $protprod)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\invProtprod  $inv_protprod
     * @return \Illuminate\Http\Response
     */
    public function edit(invProtprod $protprod)
    {
        //
        $protprod=invProtprod::findOrfail($id_protprod);

        return view('investigacion.protprod.edit', compact('protprod'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\invProtprod  $inv_protprod
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_protprod)
    {
        //
        $datosProt = request()->except(['_token','_method']);
        invProtprod::where('id_protprod','=',$id_protprod)->update($datosProt);

        $prot=invProtprod::all();
        return view('investigacion.protprod.index',compact('prot'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\invProtprod  $inv_protprod
     * @return \Illuminate\Http\Response
     */
    public function destroy(invProtprod $protprod)
    {
        //
        $protprod->delete();
        return redirect('protprod');
    }
}
