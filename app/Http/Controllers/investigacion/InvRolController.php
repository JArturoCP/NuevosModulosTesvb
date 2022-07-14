<?php

namespace App\Http\Controllers\investigacion;

use App\Models\investigacion\InvRol;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class InvRolController extends Controller
{

    public function index()
    {
        $datos['roles']=InvRol::paginate(10); 
        return view("investigacion.roles.index",$datos);
        
    }


    public function create()
    {
        //
        return view("investigacion.roles.create");

    }

 
    public function store(Request $request)
    {

        $datosRol=request()->except('_token');

        InvRol::insert($datosRol);

        return redirect('investigacion-rol');

        
    }


    public function show(InvRol $investigacion_rol)
    {
        //
    }
 
    public function edit($id_rol)
    {
        //
        dd('dd');
        $rol= InvRol::findOrFaild($id_rol);

        return view('investigacion.roles.edit',compact('rol'));


    }


    public function update(Request $request, InvRol $investigacion_rol)
    {
        //
    }


    public function destroy($id_rol)    
    {
        
        
        InvRol::destroy($id_rol);
        return redirect('investigacion-rol');
    } 
}


