<?php

namespace App\Http\Controllers\investigacion;

use App\Http\Controllers\Controller;
use App\Models\investigacion\InvAspecto;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvAspectoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $aspectos = InvAspecto::all();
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
         return redirect()->route('investigacion-aspectos.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\investigacion\InvAspecto  $aspectos
     * @return \Illuminate\Http\Response
     */
    public function show(InvAspecto $aspectos)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\investigacion\InvAspecto  $aspectos
     * @return \Illuminate\Http\Response
     */
    public function edit(InvAspecto $id_aspecto)
    {
        $aspecto = InvAspecto::findOrfail($id_aspecto);

    dd($aspecto);

        return view('investigacion.aspectos.edit', compact('aspecto'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\investigacion\InvAspecto  $aspectos
     * @return \Illuminate\Http\Response
     */
    // public function update(Request $request, $id_aspecto)
    // {

    //     $request->validate([
    //         'descripcion_a'=>'required'
    //     ]);
    // $aspecto=DB::table('aspectos')->where('id_aspecto',$id_aspecto)->update([
    //     'descripcion_a'=> $request->descripcion_a
    // ]);
    // return redirect()->back();
    // }

    public function update(Request $request, InvAspecto $aspecto)
    {
        request()->validate(InvAspecto::$rules);

        $aspecto->update($request->all());

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvAspecto  $aspectos
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvAspecto $aspecto)
    {
        dd($aspecto);
        $aspecto = InvAspecto::find($id)->delete();

        Toastr::success('Registro eliminado correctamente','Exito');

        return redirect('investigacion-aspectos');
    }

}
