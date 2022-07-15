<?php

namespace App\Http\Controllers\investigacion;
use App\Http\Controllers\Controller;
use App\Models\general\GnralCarrera;
use App\Models\investigacion\InvLinea;
use Brian2694\Toastr\Facades\Toastr;
use App\Models\investigacion\inv_valores;
use CreateInvLineasTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class InvLineaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $lineas = InvLinea::all();
        $carreras = GnralCarrera::all();
        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
        ];
        return view('investigacion\lineas\index',['breadcrumbs' => $breadcrumbs, 'lineas' => $lineas, 'carreras'=>$carreras ]);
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
        

        request()->validate(InvLinea::$rules);

        $datosLineas = request()->except(['_token','_method','mode']);
        InvLinea::insert($datosLineas);
        Toastr::success('La línea ha sido registrada correctamente','Exito');
        
        return redirect()->route('investigacion-linea.index');

    }

    // {

    //     if($request->descripcion_l){
    //         $datosLineas = request()->except('_token');

    //         InvLinea::insert($datosLineas);
    //         Toastr::success('Registro guardado correctamente','Exito');
    //     }
    //      return redirect()->route('investigacion-jefe-de-departamento-linea.index');
    // }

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
        request()->validate(InvLinea::$rules);

        $datosLineas = request()->except(['_token','_method']);
        InvLinea::where('id_linea','=',$id_linea)->update($datosLineas);
        Toastr::success('La línea ha sido editada correctamente','Exito');
    
        return redirect()->route('investigacion-linea.index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvLinea $inv_lineas
     * @return \Illuminate\Http\Response
     */

    public function destroy(InvLinea $investigacion_linea)

        {

            if($investigacion_linea->descripcion_l){
        
            $linea=InvLinea::where('id_linea',$investigacion_linea->id_linea);
            $linea->delete();
            Toastr::success('La línea ha sido borrada correctamente','Exito');
            }

             return redirect()->route('investigacion-jefe-de-departamento-linea.index');
        }
    }


