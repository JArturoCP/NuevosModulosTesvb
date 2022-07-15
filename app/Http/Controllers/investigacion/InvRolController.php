<?php

namespace App\Http\Controllers\investigacion;

use App\Models\investigacion\InvRol;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;

class InvRolController extends Controller
{

    public function index()
    {
        $roles = InvRol::all();
        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
        ];
        return view('investigacion.roles.index',['breadcrumbs' => $breadcrumbs, 'roles' => $roles]);
    }


    public function create()
    {
        //
    }

 
    public function store(Request $request)
    {
        $customMessages = [
            'descripcion_r.required' => 'El campo es obligatorio.',
        ];

        request()->validate(InvRol::$rules, $customMessages);
        
        $datosResultado = request()->except('_token', 'mode');

        InvRol::insert($datosResultado);
        Toastr::success('Registro guardado correctamente','Exito');

        return redirect()->route('investigacion-jefe-de-departamento-rol.index');
    }


    public function show(InvRol $investigacion_rol)
    {
        //
    }
 
    public function edit($id_rol)
    {
        //
    }


    public function update(Request $request, InvRol $investigacion_rol)
    {
        $customMessages = [
            'descripcion_r.required' => 'El campo es obligatorio.',
        ];

        request()->validate(InvRol::$rules, $customMessages);
        
        $datosResultado = request()->except(['_token','_method']);

        $investigacion_rol->update($datosResultado);
        Toastr::success('Registro editado correctamente','Exito');

        return redirect()->back();
    }


    public function destroy(InvRol $investigacion_rol)    
    {
        if($investigacion_rol->investigadores->count() == '0')
        {
            $investigacion_rol->delete();
            Toastr::success('Registro eliminado correctamente','Exito');
        }
        else {
            Toastr::warning('El registro no puede ser eliminado, ya que se encuentran registros relacionados.');
        }
        return redirect('investigacion-jefe-de-departamento-rol');
    } 
}


