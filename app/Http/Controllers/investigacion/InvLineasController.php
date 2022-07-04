<?php

namespace App\Http\Controllers\investigacion;

use App\Models\inv_lineas;
use App\Models\inv_valores;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class InvLineasController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $lineas=inv_lineas::all();
        return view('investigacion.lineas.index',compact('lineas'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        return view('investigacion.lineas.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'descripcion_l' => 'required|max:30',
        ]);

        $datosLineas = request()->except('_token');
        inv_lineas::insert($datosLineas);
         return redirect()->route('lineas.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\inv_lineas  $inv_lineas
     * @return \Illuminate\Http\Response
     */
    public function show(inv_lineas $inv_lineas)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\inv_lineas  $inv_lineas
     * @return \Illuminate\Http\Response
     */
    public function edit(inv_lineas $linea)
    {

        $linea=inv_lineas::findOrfail($id_linea);

        return view('investigacion.lineas.edit', compact('linea'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\inv_lineas  $inv_lineas
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_linea )
    {
        $request->validate([
            'descripcion_l' => 'required|max:30',
        ]);

        $datosLineas = request()->except(['_token','_method']);
        inv_lineas::where('id_linea','=',$id_linea)->update($datosLineas);

        $lineas=inv_lineas::all();
        return view('investigacion.lineas.index',compact('lineas'));

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\inv_lineas  $inv_lineas
     * @return \Illuminate\Http\Response
     */
    public function destroy(inv_lineas $linea)
    {
        $linea->delete();
          return redirect('lineas');
    }
}
