<?php

namespace App\Http\Controllers;

use App\Models\GnralAnalisisContexto;
use Illuminate\Http\Request;

class GnralAnalisisContextoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $discapacidad = new GnralAnalisisContexto();
        return view('ejes.create', compact('discapacidad'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\GnralAnalisisContexto  $gnralAnalisisContexto
     * @return \Illuminate\Http\Response
     */
    public function show(GnralAnalisisContexto $gnralAnalisisContexto)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\GnralAnalisisContexto  $gnralAnalisisContexto
     * @return \Illuminate\Http\Response
     */
    public function edit(GnralAnalisisContexto $gnralAnalisisContexto)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\GnralAnalisisContexto  $gnralAnalisisContexto
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, GnralAnalisisContexto $gnralAnalisisContexto)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\GnralAnalisisContexto  $gnralAnalisisContexto
     * @return \Illuminate\Http\Response
     */
    public function destroy(GnralAnalisisContexto $gnralAnalisisContexto)
    {
        //
    }
}
