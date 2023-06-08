<?php

namespace App\Http\Controllers;

use App\Models\gnral_ejes;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\gnral_factores;
use Illuminate\Support\Facades\DB;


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
        //$factores = new gnral_factores();
        $ejes = gnral_factores::pluck('desc_factor','id_eje');
        return view('Vista_administrador.CreateFactores', compact('ejes'));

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
            'desc_factor' => 'required|unique:gnral_factores,desc_factor',
        ]);
        $factores = gnral_factores::create(['desc_factor' =>$request->input('desc_factor')]);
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
        return view('Vista_administrador.EditFactores',compact('factores'));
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
        ]);
        $factore = gnral_factores::find($id);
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
        //DB::table("gnral_factores")->where('id_factor',$id)->delete();
        //return redirect()->route('factores.index');
        DB::table("gnral_factores")->where('id_factor',$id)->delete();
        return redirect()->route('factores.index');

    }
}
