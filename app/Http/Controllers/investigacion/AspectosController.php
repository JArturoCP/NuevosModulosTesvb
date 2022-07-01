<?php

namespace App\Http\Controllers\investigacion;

use App\Models\Aspectos;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\DB;

class AspectosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $aspectos = Aspectos::all();
        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
        ];
        return view('investigacion.aspectos.index',['breadcrumbs' => $breadcrumbs, 'aspectos' => $aspectos]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('investigacion.aspectos.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if($request->descripcion_a){
            $datosAspectos = request()->except('_token');

            Aspectos::insert($datosAspectos);
            Toastr::success('Registro guardado correctamente','Exito');
        }
         return redirect()->route('aspectos.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Aspectos  $aspectos
     * @return \Illuminate\Http\Response
     */
    public function show(Aspectos $aspectos)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Aspectos  $aspectos
     * @return \Illuminate\Http\Response
     */
    public function edit(Aspectos $aspectos)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Aspectos  $aspectos
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_aspecto)
    {

        $request->validate([
            'descripcion_a'=>'required'
        ]);
    $aspecto=DB::table('aspectos')->where('id_aspecto',$id_aspecto)->update([
        'descripcion_a'=> $request->descripcion_a
    ]);
    return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Aspectos  $aspectos
     * @return \Illuminate\Http\Response
     */
    public function destroy(Aspectos $aspecto)
    {
        $aspecto->delete();
        Toastr::success('Registro eliminado correctamente','Exito');

        return redirect('aspectos');
    }
}
