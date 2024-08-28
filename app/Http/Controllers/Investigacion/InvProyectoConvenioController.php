<?php

namespace App\Http\Controllers\Investigacion;

use App\Http\Controllers\Controller;
use App\Models\investigacion\InvProyectoVinculacion;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class InvProyectoConvenioController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        $this->middleware('permission:Investigacion Ver Proyecto Convenio|Investigacion Crear Proyecto Convenio|Investigacion Editar Proyecto Convenio|Investigacion Borrar Proyecto Convenio', ['only' => ['index']]);
        $this->middleware('permission:Investigacion Crear Proyecto Convenio', ['only' => ['create', 'store']]);
        $this->middleware('permission:Investigacion Editar Proyecto Convenio', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Investigacion Borrar Proyecto Convenio', ['only' => ['destroy']]);
    }

    public function index()
    {
        //

        $convenios=InvProyectoVinculacion::all();
        return view("investigacion.convenios.index",compact("convenios"));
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
        //dd($request->all());


        $request->validate([
            'institucion'=>'required',
            'convenio'=>'required|file',
            'terminos'=>'required'
        ]);
        $documento = $request->file('convenio');
        $ruta = $documento->store('convenios','public'); //Guarda archivo en clase/id del owner
        //dd($ruta);

        InvProyectoVinculacion::create([
            'desc_institucion'=>$request->institucion,
            'convenio'=>$ruta,
            'terminos_convenio'=>$request->terminos,
        ]);

        Toastr::success('Registro guardado correctamente','Exito');
       // dd($request->all());
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InvProyectoVinculacion $investigacion_jd_convenio)
    {

        if($request->edicion==1) {
            $request->validate([
                'institucion' => 'required',
                'terminos' => 'required'
            ]);

            $investigacion_jd_convenio->update([
                'esc_institucion' => $request->institucion,
                'terminos_convenio' => $request->terminos,
            ]);
        }
        else{
            $request->validate([
                'convenio' => 'required',
            ]);
            $documento = $request->file('convenio');

            $ruta = $documento->store('convenios','public'); //Guarda archivo en clase/id del owner


            $investigacion_jd_convenio->update([
                'convenio' => $ruta,
            ]);
        }
        Toastr::success('Registro guardado correctamente','Exito');
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvProyectoVinculacion $investigacion_jd_convenio)
    {
        $investigacion_jd_convenio->delete();
        return redirect()->back();
    }
}
