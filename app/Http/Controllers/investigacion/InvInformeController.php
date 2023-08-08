<?php

namespace App\Http\Controllers\investigacion;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use App\Models\investigacion\InvInforme;
use App\Models\investigacion\InvTipo;


class InvInformeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     * Función que retorna la vista principal
     * de infromes para Jefes de departamento 
     */
    public function index()
    {
        $informes = InvInforme::orderBy('fecha_inicio','ASC')->get();
        $tipos = InvTipo::all();
        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
        ];
        
        return view('investigacion.informes.index', [
            'breadcrumbs' => $breadcrumbs, 
            'informes' => $informes,
            'tipos' => $tipos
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
     * Función para la validación y guardado de
     * nuevos informes
     */
    public function store(Request $request)
    {
        $request->validate([
            'fecha_inicio' => 'required|before:fecha_fin',
            'fecha_fin' => 'required|after:fecha_inicio',
            'id_tipo' => 'required',
            'descripcion' => 'required'
        ]);

        InvInforme::create([
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
            'id_tipo' => $request->id_tipo,
            'descripcion' => $request->descripcion
        ]);

        Toastr::success('El informe ha sido registrada correctamente','Exito');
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
     * Función para la validación y actualización de
     * informes
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'fecha_inicio' => 'required',
            'fecha_fin' => 'required',
            'id_tipo' => 'required',
            'descripcion' => 'required'
        ]);
        
        InvInforme::where('id_informe',$request->id_informe)->update([
            'fecha_fin' => $request->fecha_fin,
            'fecha_inicio' => $request->fecha_inicio,
            'id_tipo' => $request->id_tipo,
            'descripcion' => $request->descripcion
        ]);

        Toastr::success('El informe ha sido registrado correctamente','Exito');
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     * Función que elimina un informe
     * Si el informe tiene informes de protocolo
     * relacionados, este registro no puede ser eliminado
     * La restricción para esta eliminacion se encuentra
     * el el index.blade
     */
    public function destroy($id)
    {
        $informe = InvInforme::where('id_informe',$id)->delete();
        
        Toastr::success('El informe ha sido eliminado correctamente','Exito');
        return redirect()->back();
    }
}
