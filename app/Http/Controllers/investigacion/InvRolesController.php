<?php

namespace App\Http\Controllers\investigacion;

use App\Models\InvRoles;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class InvRolesController extends Controller
{

    public function index()
    {
        $datos['roles']=InvRoles::paginate(10); 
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

        invRoles::insert($datosRol);

        return redirect('roles');

        
    }


    public function show(InvRoles $invRoles)
    {
        //
    }
 
    public function edit( $id_rol)
    {
        //
        dd('dd');
        $rol= InvRoles::findOrFaild($id_rol);

        return view('investigacion.roles.edit',compact('rol'));


    }


    public function update(Request $request, InvRoles $invRoles)
    {
        //
    }


    public function destroy($id_rol)    
    {
        
        
        invRoles::destroy($id_rol);
        return redirect('roles');
    } 
}


