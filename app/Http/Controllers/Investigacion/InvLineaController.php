<?php

namespace App\Http\Controllers\Investigacion;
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
    function __construct()
    {
        $this->middleware('permission:Investigacion Ver Linea|Investigacion Crear Linea|Investigacion Editar Linea|Investigacion Borrar Linea', ['only' => ['index']]);
        $this->middleware('permission:Investigacion Crear Linea', ['only' => ['create', 'store']]);
        $this->middleware('permission:Investigacion Editar Linea', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Investigacion Borrar Linea', ['only' => ['destroy']]);
    }

    public function index()
    {
        $lineas = InvLinea::all();
        $carreras = GnralCarrera::all();
        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
        ];
        return view('investigacion.lineas.index',['breadcrumbs' => $breadcrumbs, 'lineas' => $lineas, 'carreras'=>$carreras ]);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        return view(' investigacion-jd-linea.create');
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

        return redirect()->route('investigacion-jd-linea.index');

    }

    // {

    //     if($request->descripcion_l){
    //         $datosLineas = request()->except('_token');

    //         InvLinea::insert($datosLineas);
    //         Toastr::success('Registro guardado correctamente','Exito');
    //     }
    //      return redirect()->route('investigacion-jd-linea.index');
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

        return view('investigacion-jd-linea.edit', compact('linea'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InvLinea  $inv_lineas
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InvLinea $investigacion_jd_linea )
    {
        request()->validate(InvLinea::$rules);

        $datosLinea = request()->except(['_token','_method', 'id_linea']);

        $investigacion_jd_linea->update($datosLinea);
        Toastr::success('La línea ha sido editada correctamente','Exito');

        return redirect()->route('investigacion-jd-linea.index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvLinea $inv_lineas
     * @return \Illuminate\Http\Response
     */

    public function destroy(InvLinea $investigacion_jd_linea)

        {

            if($investigacion_jd_linea->protocolos->count()=='0')
            {

            $investigacion_jd_linea->delete();
            Toastr::success('La línea ha sido borrada correctamente','Exito');
            }
            else {
                Toastr::warning('La linea no puede ser eliminada, ya que se encuentran registros relacionados.');
            }

             return redirect()->route('investigacion-jd-linea.index');
        }
    }


