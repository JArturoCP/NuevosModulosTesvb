<?php

namespace App\Http\Controllers\Investigacion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use App\Models\investigacion\InvDocumento;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\File;

class InvDocumentoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        $this->middleware('permission:Investigacion Ver Documento|Investigacion Crear Documento|Investigacion Editar Documento|Investigacion Borrar Documento',['only' => ['index']]);
        $this->middleware('permission:Investigacion Crear Documento', ['only' => ['create','store']]);
        $this->middleware('permission:Investigacion Editar Documento', ['only' => ['edit','update']]);
        $this->middleware('permission:Investigacion Borrar Documento', ['only' => ['destroy']]);
    }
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
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(InvDocumento::$rules);

        $documento = $request->file('documento');
        $ruta = $documento->store($request->propietario . '/' . $request->propietario_id); //Guarda archivo en clase/id del owner

        $documento_nuevo = new InvDocumento([
            'propietario_id' => $request->propietario_id,
            'propietario_type' => $request->propietario_type,
            'nombre' => $documento->getClientOriginalName(),
            'mime' => $documento->getMimeType(),
            'ruta' => $ruta,
        ]);
        $documento_nuevo->save();

        Toastr::success('Documento guardado correctamente','Exito');

        return redirect()->back();

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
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
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvDocumento $investigacion_g_documento)
    {
        $investigacion_g_documento->delete();
        Toastr::success('Documento eliminado correctamente','Exito');

        return redirect()->back();
    }

    public function download(InvDocumento $investigacion_g_documento)
    {
        //dd(File::exists(storage_path('app/' . $investigacion_g_documento->ruta)));
        //dd("ok");
        // posible codigo para descargar informes
        ///return response()->download(storage_path('app/' . $investigacion_g_documento->ruta), $investigacion_g_documento->nombre, ['Content-Type' => $investigacion_g_documento->mime]);

        //codigo descargar protocolos

//dd($investigacion_g_documento);

        if(File::exists(storage_path('app/public/' . $investigacion_g_documento->ruta)))
            return response()->download(storage_path('app/public/' . $investigacion_g_documento->ruta), $investigacion_g_documento->nombre, ['Content-Type' => $investigacion_g_documento->mime]);
        else
            return response()->download(storage_path('app/' . $investigacion_g_documento->ruta), $investigacion_g_documento->nombre, ['Content-Type' => $investigacion_g_documento->mime]);

    }
}
