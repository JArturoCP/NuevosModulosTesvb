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
        $factores=gnral_factores::all();
        return view("Vista_administrador.TableFactores",compact("factores"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $eje = gnral_ejes::all();
        return view("Vista_administrador.CreateFactores",compact('eje'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            "desc_factor" => "required",
            "descripcion" => "required",
        ]);

        $factores = gnral_factores::create([
            'desc_factor' => $request->desc_factor
        ]);

        $descripciones = is_array($request->descripcion) ? $request->descripcion : [$request->descripcion];

        foreach ($descripciones as $eje) {
            $asigna_eje = gnral_factores::firstOrCreate([
                'desc_factor' => $factores->desc_factor,
                'id_eje' => $eje
            ]);
        }

        return redirect()->route('factores.index');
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
    public function destroy($id)
    {
        DB::table("gnral_factores")->where('id_factor',$id)->delete();
        return redirect()->route('factores.index');

    }
}
