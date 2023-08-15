<?php

namespace App\Http\Controllers;

use App\Models\gnral_ejes;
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
        $this->middleware('permission:Ver-Ejes|Crear-Ejes|Editar-Ejes|Borrar-Ejes',['only' => ['index']]);
        $this->middleware('permission:Crear-Ejes', ['only' => ['create','store']]);
        $this->middleware('permission:Editar-Ejes', ['only' => ['edit','update']]);
        $this->middleware('permission:Borrar-Ejes', ['only' => ['destroy']]);
    }
    public function index()
    {
        $ejes = gnral_ejes::all();
        return view('ejes.index',compact('ejes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $ejes = new gnral_ejes();
        return view('ejes.create', compact('ejes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $ejes = gnral_ejes::create($request->all());
        return redirect()->route('ejes.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\gnral_ejes  $gnral_ejes
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $ejes = gnral_ejes::find($id);
        return redirect("ejes")->with('show', $ejes);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\gnral_ejes  $gnral_ejes
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $ejes = gnral_ejes::find($id);
        return view('ejes.edit',compact('ejes'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\gnral_ejes  $gnral_ejes
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'descripcion' => 'required',
        ]);
        $eje = gnral_ejes::find($id);
        $eje-> descripcion = $request->input('descripcion');
        $eje->save();

        return redirect()->route('ejes.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\gnral_ejes  $gnral_ejes
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table("gnral_ejes")->where('id',$id)->delete();
        return redirect()->route('ejes.index');
    }
}
