<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gnral_analisis;

class gnral_analisisController extends Controller
{
    public function index()
    {
        $Datos_Analisis = Gnral_analisis::all();
        return view('vista_docente.modal_planear',compact('Datos_Analisis'));
    }

    public function create()
    {
        return view('gnral_analisis.CreateAnalisis');
    }

    public function store(Request $request)
    {


    }

    public function show($id)
    {

    }

    public function edit($id)
    {

    }

    public function update(Request $request, $id)
    {

    }

    public function destroy($id)
    {

    }
}
