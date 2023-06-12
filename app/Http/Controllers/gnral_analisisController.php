<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\gnral_analisis;

class gnral_analisisController extends Controller
{
    public function index()
    {
        $analisis = gnral_analisis::all();

        return view('vista_docente.modal_planear', compact('analisis'));
    }

    public function create()
    {
        return view('gnral_analisis.CreateAnalisis');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'num_estudiantes' => 'required',
            'estudiantes_hombre' => 'required',
            'estudiantes_mujeres' => 'required',
            'estudiantes_repeticion' => 'required',
            'estudiantes_especial' => 'required',
            'indice_aprovechamiento' => 'required',
            'resultados_evaluacion' => 'required',
        ]);

        gnral_analisis::create($validatedData);

        return redirect()->route('gnral_analisis.show');
    }

    public function show($id)
    {
        $analisis = gnral_analisis::findOrFail($id);

        return view('gnral_analisis.show', compact('analisis'));
    }

    public function edit($id)
    {
        $analisis = gnral_analisis::findOrFail($id);

        return view('gnral_analisis.edit', compact('analisis'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'num_estudiantes' => 'required',
            'estudiantes_hombre' => 'required',
            'estudiantes_mujeres' => 'required',
            'estudiantes_repeticion' => 'required',
            'estudiantes_especial' => 'required',
            'indice_aprovechamiento' => 'required',
            'resultados_evaluacion' => 'required',
        ]);

        $analisis = gnral_analisis::findOrFail($id);
        $analisis->update($validatedData);

        return redirect()->route('gnral_analisis.show', ['id' => $id]);
    }

    public function destroy($id)
    {
        $analisis = gnral_analisis::findOrFail($id);
        $analisis->delete();

        return redirect()->route('gnral_analisis.index');
    }
}
