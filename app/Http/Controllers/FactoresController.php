<?php

namespace App\Http\Controllers;

use Exception;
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
    public function index()
    {
        //Con paginación
        //return "prueba";
        $factores = gnral_factores::all();
        return view('Vista_administrador.TableFactores',compact('factores'));
        //al usar esta paginacion, recordar poner en el el index.blade.php este codigo  {!! $roles->links() !!}
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $factores = new gnral_factores();
        $ejes = gnral_ejes::pluck('descripcion','descripcion')->all();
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
            'desc_factor',
            'descripcion',
        ]);
        $factores = gnral_factores::create(['desc_factor' =>$request->input('desc_factor')]);
        //$ejes = $request::all();
        //$factores = gnral_factores::create();
        $factores->assignEje($request->input('id'));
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
        $factoresejes = $factores->ejes->pluck('desc_factor','descripcion')->all();
        return view('Vista_administrador.EditFactores',compact('factores','ejes','factoresejes'));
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
        $factore-> desc_factor = $request->input('desc_factor');
        $factore->assignEje($request->input('id_eje'));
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
        //DB::table("gnral_factores")->where('id_factor',$id)->delete();
        //return redirect()->route('factores.index');
        DB::table("gnral_factores")->where('id_factor',$id)->delete();
        return redirect()->route('factores.index');

    }
}
