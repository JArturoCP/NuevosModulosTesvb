<?php

namespace App\Http\Controllers\Investigacion;

use App\Models\investigacion\InvEvidencia;
use App\Models\investigacion\InvProductose;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;


class InvProductoseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        $this->middleware('permission:Investigacion Ver Productos Esperados|Investigacion Ver Productos Esperados|Investigacion Crear Productos Esperados|Investigacion Borrar Productos Esperados',['only' => ['index']]);
        $this->middleware('permission:Investigacion Crear Productos Esperados', ['only' => ['create','store']]);
        $this->middleware('permission:Investigacion Editar Productos Esperados', ['only' => ['edit','update']]);
        $this->middleware('permission:Investigacion Borrar Productos Esperados', ['only' => ['destroy']]);
    }
    public function index()
    {
       // dd("ok");
        $productose = InvProductose::where("estado",1)->get();
        $solicitudProductos=InvProductose::where("estado",0)->get();
        $evidencias = InvEvidencia::all();
        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
        ];
        return view('investigacion.productose.index',
                    ['breadcrumbs' => $breadcrumbs,
                    'evidencias' => $evidencias,
                    'productose' => $productose,
                    'solicitudProductos'=>$solicitudProductos,
                        ]);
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
        $request->validate(InvProductose::$rules);

        $datosProducto = $request->except('_token', 'mode');
        if (!isset($datosProducto['fundamento'])) {
            $datosProducto['fundamento'] = "Reglamento de investigacion en ciencia y tecnologia del Tecnologico de estudios Superiores de Valle de Bravo, capitulo VIII Productos de la investigacion";
        }

        if (!isset($datosProducto['estado'])) {
            $datosProducto['estado'] = 1;
        }

        InvProductose::insert($datosProducto);
        Toastr::success('Registro guardado correctamente', 'Exito');
        return redirect()->route('investigacion-jd-productose.index');
    }



    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InvProductose  $InvProductose
     * @return \Illuminate\Http\Response
     */
    public function show(InvProductose $productose)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InvProductose  $InvProductose
     * @return \Illuminate\Http\Response
     */
    public function edit(InvProductose $productose)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InvProductose  $InvProductose
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InvProductose $investigacion_jd_productose)
    {
        //dd($request->all());
        if($request->edicion==1) {
            $request->validate(["descripcion_pe"=>'required']);
            $investigacion_jd_productose->update([
                'descripcion_pe'=>$request->descripcion_pe,
            ]);
        }
        else
        {
            $request->validate(["fundamento"=>'required',
                "veredicto"=>'required']);
            $investigacion_jd_productose->update([
                'fundamento'=>$request->fundamento,
                'estado'=>$request->veredicto
            ]);
        }
        Toastr::success('Registro editado correctamente','Exito');

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvProductose  $InvProductose
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvProductose $investigacion_jd_productose)
    {
        if($investigacion_jd_productose->evidencias->count() == '0' && $investigacion_jd_productose->protocolos->count() == '0')
        {
            $investigacion_jd_productose->delete();
            Toastr::success('Registro eliminado correctamente','Exito');
        }
        else {
            Toastr::warning('El registro no puede ser eliminado, ya que se encuentran registros relacionados.');
        }
        return redirect('investigacion-jd-productose');
    }
}
