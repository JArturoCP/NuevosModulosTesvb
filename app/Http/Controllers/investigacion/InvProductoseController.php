<?php

namespace App\Http\Controllers\investigacion;

use App\Models\inv_productose;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class InvProductoseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $producto=inv_productose::all();
       return view('investigacion.productose.index',compact('producto')); 
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('investigacion.productose.create');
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
        $datosProducto = request()->except('_token');

        inv_productose::insert($datosProducto);
        return redirect()->route('productose.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\inv_productose  $inv_productose
     * @return \Illuminate\Http\Response
     */
    public function show(inv_productose $productose)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\inv_productose  $inv_productose
     * @return \Illuminate\Http\Response
     */
    public function edit(inv_productose $productose)
    {
        //
        $productose=inv_productose::findOrfail($id_productose);

        return view('investigacion.productose.edit', compact('productose'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\inv_productose  $inv_productose
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_produtose)
    {
        //
        $datosProducto = request()->except(['_token','_method']);
        inv_productose::where('id_productose','=',$id_produtose)->update($datosProducto);

        $producto=inv_productose::all();
        return view('investigacion.productose.index',compact('producto'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\inv_productose  $inv_productose
     * @return \Illuminate\Http\Response
     */
    public function destroy(inv_productose $productose)
    {
        //
        $productose->delete();
        return redirect('productose');
    }
}
