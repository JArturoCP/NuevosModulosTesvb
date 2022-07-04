<?php

namespace App\Http\Controllers\investigacion;
use App\Http\Controllers\Controller;
use App\Models\investigacion\InvLinea;
use App\Models\inv_valores;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class InvLineaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $lineas=InvLinea::all();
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
        InvLinea::insert($datosLineas);
         return redirect()->route('lineas.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InvLinea  $inv_lineas
     * @return \Illuminate\Http\Response
     */
    public function show(InvLinea $inv_lineas)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InvLinea  $inv_lineas
     * @return \Illuminate\Http\Response
     */
    public function edit(InvLinea $linea)
    {
        dd('prueba');
        $linea=InvLinea::findOrfail($id_linea);

        return view('investigacion.lineas.edit', compact('linea'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InvLinea  $inv_lineas
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_linea )
    {
       
        $request->validate([
            'descripcion_l' => 'required|max:30',
        ]);

        $datosLineas = request()->except(['_token','_method']);
        InvLinea::where('id_linea','=',$id_linea)->update($datosLineas);

        $lineas=InvLinea::all();
        return view('investigacion.lineas.index',compact('lineas'));

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvLinea $inv_lineas
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvLinea $linea)
    {
        $linea->delete();
          return redirect('lineas');
    }
}

