<?php

namespace App\Http\Controllers\Investigacion;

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

    function __construct()
    {
<<<<<<< HEAD
        $this->middleware('permission:Ver Aspecto|crear-Aspecto|Editar-Aspecto|Borrar-Aspecto',['only' => ['index']]);
        $this->middleware('permission:Crear-Aspecto', ['only' => ['create','store']]);
        $this->middleware('permission:Editar-Aspecto', ['only' => ['edit','update']]);
        $this->middleware('permission:Borrar-Aspecto', ['only' => ['destroy']]);
=======
        $this->middleware('permission:Investigacion Ver Aspecto|Investigacion Crear Aspecto|Investigacion Editar Aspecto|Investigacion Borrar Aspecto',['only' => ['index']]);
        $this->middleware('permission:Investigacion Crear Aspecto', ['only' => ['create','store']]);
        $this->middleware('permission:Investigacion Editar Aspecto', ['only' => ['edit','update']]);
        $this->middleware('permission:Investigacion Borrar Aspecto', ['only' => ['destroy']]);
>>>>>>> 47971511d9b2e5aca315b9289b44ee526214a696
    }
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
        request()->validate(InvAspecto::$rules);

        $datosAspectos = request()->except('_token', 'mode');

        InvAspecto::insert($datosAspectos);
        Toastr::success('Registro guardado correctamente','Exito');

        return redirect()->route('investigacion-jd-aspecto.index');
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
    public function edit(InvAspecto $investigacion_jd_aspecto)
    {

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\investigacion\InvAspecto  $aspectos
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InvAspecto $investigacion_jd_aspecto)
    {
        request()->validate(InvAspecto::$rules);

        $datosAspecto = request()->except(['_token','_method']);

        $investigacion_jd_aspecto->update($datosAspecto);
        Toastr::success('Registro editado correctamente','Exito');

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvAspecto  $aspectos
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvAspecto $investigacion_jd_aspecto)
    {
        if($investigacion_jd_aspecto->aspectosValores->count() == '0')
        {
            $investigacion_jd_aspecto->delete();
            Toastr::success('Registro eliminado correctamente','Exito');
        }
        else {
            Toastr::warning('El registro no puede ser eliminado, ya que se encuentran registros relacionados.');
        }
        return redirect('investigacion-jd-aspecto');
    }

}
