<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\gnral_factores;
use Illuminate\Support\Facades\DB;
use App\Models\gnral_ejes;


class FactoresController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        $this->middleware('permission:Ver-Vista_Administrador|Crear-Vista_Administrador|Editar-Vista_Administrador|Borrar-Vista_Administrador',['only' => ['index']]);
        $this->middleware('permission:Crear-Vista_Administrador', ['only' => ['create','store']]);
        $this->middleware('permission:Editar-Vista_Administrador', ['only' => ['edit','update']]);
        $this->middleware('permission:Borrar-Vista_Administrador', ['only' => ['destroy']]);
    }
    public function index()
    {
        //Con paginación
        //return "prueba";
        $factores = gnral_factores::all();
        $ejes = gnral_ejes::all();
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
        $factores = new gnral_factores();
        $ejes = gnral_ejes::select("id","descripcion")->get()->pluck("descripcion","id");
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
        $factores = gnral_factores::create([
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
        $factores = gnral_factores::find($id);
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
        $factores = gnral_factores::find($id);
        $ejes = gnral_ejes::pluck('descripcion','descripcion')->all();
        return view('Vista_administrador.EditFactores',compact('factores','ejes'));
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
            'descripcion' => 'required',
        ]);
        $factore = gnral_factores::find($id);
        $eje= gnral_ejes::pluck('descripcion','descripcion')->all();
        $factore-> desc_factor = $request->input('desc_factor');
        $factore->save();

        return redirect()->route('factores.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        DB::table("gnral_factores")->where('id_factor',$id)->delete();
        return redirect()->route('factores.index');

    }
}
