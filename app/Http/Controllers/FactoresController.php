<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\gnral_factores;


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
        return view('Vista_administrador.CreateFactores', compact('factores'));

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
    public function show($id_factor)
    {
       //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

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

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id_factor)
    {
        gnral_factores::find($id_factor)->delete();
        return redirect()->route('factores.index');
    }
}
