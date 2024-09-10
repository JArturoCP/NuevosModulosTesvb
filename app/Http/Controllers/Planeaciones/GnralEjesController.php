<?php

namespace App\Http\Controllers\Planeaciones;

use App\Http\Controllers\Controller;
use App\Models\Planeaciones\Plan_ejes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GnralEjesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        $this->middleware('permission:Planeacion ver Ejes|Planeacion Crear Ejes|Planeacion Editar Ejes|Planeacion Borrar Ejes', ['only' => ['index']]);
        $this->middleware('permission:Planeacion Crear Ejes', ['only' => ['create', 'store']]);
        $this->middleware('permission:Planeacion Editar Ejes', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Planeacion Borrar Ejes', ['only' => ['destroy']]);
    }

    public function index()
    {
        $ejes = Plan_ejes::all();

        return view('planeaciones.ejes.index',compact('ejes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $ejes = new Plan_ejes();
        return view('planeaciones.ejes.create', compact('ejes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $ejes = Plan_ejes::create($request->all());
        return redirect()->route('ejes.index')->with('success', 'Eje creado exitosamente!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Planeaciones\Plan_ejes  $plan_ejes
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $ejes = Plan_ejes::find($id);
        return redirect("ejes")->with('show', $ejes);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Planeaciones\Plan_ejes  $gnral_ejes
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $ejes = Plan_ejes::find($id);
        if (!$ejes) {
            return redirect()->route('ejes.index')->with('error', 'El eje no existe');
        }
        return view('planeaciones.ejes.edit', compact('ejes'));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Planeaciones\plan_ejes  $gnral_ejes
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'descripcion' => 'required',
        ]);
        $eje = Plan_ejes::find($id);
        $eje-> descripcion = $request->input('descripcion');
        $eje->save();

        return redirect()->route('ejes.index')->with('success', 'Eje actualizado exitosamente!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Planeaciones\plan_ejes  $plan_ejes
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table("plan_ejes")->where('id',$id)->delete();
        return redirect()->route('ejes.index')->with('success', 'Eje eliminado exitosamente!');
    }
}
