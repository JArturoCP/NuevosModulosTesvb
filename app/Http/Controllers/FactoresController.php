<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\Plan_factores;
use Illuminate\Support\Facades\DB;
use App\Models\Plan_ejes;


class FactoresController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
   function __construct()
    {
        $this->middleware('permission:Ver-Planeacion-Vista_Administrador|Crear-Planeacion-Vista_Administrador|Editar-Planeacion-Vista_Administrador|Borrar-Planeacion-Vista_Administrador',['only' => ['index']]);
        $this->middleware('permission:Crear-Planeacion-Vista_Administrador', ['only' => ['create','store']]);
        $this->middleware('permission:Editar-Planeacion-Vista_Administrador', ['only' => ['edit','update']]);
        $this->middleware('permission:Borrar-Planeacion-Vista_Administrador', ['only' => ['destroy']]);
    }
    public function index()
    {
        //Con paginación
        //return "prueba";
        $factores = plan_factores::all();
        $ejes = plan_ejes::all();
        //$ejes = gnral_ejes::join("gnral_ejes","gnral_ejes.descripcion","gnral_factores.id_eje")
            //->where('gnral_ejes.id')
            //->select('gnral_factores.*')
            //->get();

        return view('Vista_administrador.TableFactores',compact('factores','ejes'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $factores = new plan_factores();
        $ejes = plan_ejes::select("id","descripcion")->get()->pluck("descripcion","id");
        return view('Vista_administrador.CreateFactores', compact('factores','ejes'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'desc_factor' => 'required',
            'ejes' => 'required',
        ]);
        $factores = plan_factores::create([
            'desc_factor' => $request->input('desc_factor'),
            'id_eje' => $request->input('ejes'),
        ]);
        //$ejes = gnral_ejes::create();
        //$factores = gnral_factores::create();
        //$factores->assignEje($request->input('id_eje'));
        return redirect()->route('factores.index')
            ->with('success', 'Factor Creado Correctamente');


    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $factores = plan_factores::find($id);
        return redirect("factores")->with('show', $factores);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $factores = plan_factores::find($id);
        $ejes = plan_ejes::pluck('descripcion', 'id')->all();
        return view('Vista_administrador.EditFactores', compact('factores', 'ejes'));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'desc_factor' => 'required',
            'id_eje' => 'required|integer',  // Validación corregida
        ]);

        $factore = plan_factores::find($id);
        $factore->desc_factor = $request->input('desc_factor');
        $factore->id_eje = $request->input('id_eje');
        $factore->save();

        return redirect()->route('factores.index')->with('success', 'Factor actualizado correctamente');
    }



    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        DB::table("plan_factores")->where('id_factor',$id)->delete();
        return redirect()->route('factores.index');

    }
}
