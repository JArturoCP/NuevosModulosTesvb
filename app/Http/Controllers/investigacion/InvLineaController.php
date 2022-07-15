<?php

namespace App\Http\Controllers\investigacion;
use App\Http\Controllers\Controller;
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
        $linea = InvLinea::all();
        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
        ];
        return view('investigacion\lineas\index',['breadcrumbs' => $breadcrumbs, 'lineas' => $linea]);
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
        $customMessages = [
            'descripcion_l.required' => 'El campo es obligatorio.',
            'id_carrera.required'=>'El campo es obligatorio',
        ];

        request()->validate(InvLinea::$rules, $customMessages);

        $datosLineas = request()->except(['_token','_method','mode']);
        InvLinea::insert($datosLineas);
        Toastr::success('La línea ha sido registrada correctamente','Exito');
        $lineas=InvLinea::all();
        return view('investigacion.lineas.index',compact('lineas'));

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
       
        $customMessages = [
            'descripcion_l.required' => 'El campo es obligatorio.',
            'id_carrera.required'=>'El campo es obligatorio',
        ];

        request()->validate(InvLinea::$rules, $customMessages);

        $datosLineas = request()->except(['_token','_method']);
        InvLinea::where('id_linea','=',$id_linea)->update($datosLineas);
        Toastr::success('La línea ha sido editada correctamente','Exito');
        $lineas=InvLinea::all();
        return view('investigacion.lineas.index',compact('lineas'));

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


