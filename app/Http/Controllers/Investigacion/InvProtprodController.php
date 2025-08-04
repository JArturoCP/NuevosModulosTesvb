<?php

namespace App\Http\Controllers\Investigacion;

use App\Models\investigacion\InvEvidencia;
use App\Models\investigacion\InvProductose;
use App\Models\investigacion\InvProtocolo;
use App\Models\investigacion\InvProtprod;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Validation\ValidationException;

class InvProtProdController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        $this->middleware('permission:Investigacion Ver Producto Protocolo|Investigacion Crear Producto Protocolo|Investigacion Editar Producto Protocolo|Investigacion Borrar Producto Protocolo',['only' => ['index']]);
        $this->middleware('permission:Investigacion Crear Producto Protocolo', ['only' => ['create','store']]);
        $this->middleware('permission:Investigacion Editar Producto Protocolo', ['only' => ['edit','update']]);
        $this->middleware('permission:Investigacion Borrar Producto Protocolo', ['only' => ['destroy']]);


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
        // $newProducto;
        //dd($request->all());

        if($request->newProducto!=null)
        {
            $newProducto=InvProductose::create([
                'descripcion_pe'=>$request->newProducto,
                'estado'=>0,
            ]);
        }

        $evidencia = InvEvidencia::all();

        if($evidencia == null) {//Si no se encuentran evidencias validas en el producto esperado
            Toastr::warning('El producto no puede ser agregado ya que no contiene evidencia valida');
        }
        /** Rango de Fechas Productos esperados protocolo */
        $protocolo = InvProtocolo::where('id_protocolo',$request->id_protocolo)
        ->select('inv_protocolos.*')
        ->first();
        //dd($protocolo->all());

        $request->request->add(['Fecha_de_inicio' => $protocolo->f_inicio,
            'Fecha_de_termino' => $protocolo->f_fin,
            'Fecha_ampliacion' => $protocolo->fecha_ampliacion]);

        try {
            $request->validate([
                'monto_solicitado' => 'required|numeric|min:0',
            ]);


            if($protocolo->estado == 14)
                request()->validate(InvProtprod::$rules2);
            else
                request()->validate(InvProtprod::$rules);
        } catch (ValidationException $e) {
            Toastr::warning($e.'La fecha del producto debe estar dentro del rango permitido de acuerdo al estado del protocolo');
            //return redirect()->back()->with(["open_modal_protprod"=>$protocolo->id_protocolo,"tipo_protocolo" => $protocolo->estado]);
            return redirect()->back()->withErrors($e->validator)->withInput()->with([
                'open_modal_protprod' => $protocolo->id_protocolo,
                'tipo_protocolo' => $protocolo->estado,
            ]);
        }
       // dd($request->all());

        $datosProt = request()->except('_token', 'mode', 'Fecha_de_inicio', 'Fecha_de_termino','newProducto');

       // dd($request->id_productose);
        InvProtprod::create([
            'id_protocolo'=>$request->id_protocolo,
            'id_productoe'=>$request->id_productose!=0?$request->id_productose:$newProducto->id_productose,
            'fecha'=>$request->fecha,
            'monto_solicitado'=>$request->monto_solicitado,
        ]);
        Toastr::success('Producto registrado', 'Exito');

        //return redirect()->route('investigacion.protocolos.index')->with(["open_modal_protprod"=>$protocolo->id_protocolo]);
        return redirect()->back()->with(["open_modal_protprod"=>$protocolo->id_protocolo,"tipo_protocolo" => $protocolo->estado]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InvProtProd  $inv_protprod
     * @return \Illuminate\Http\Response
     */
    public function show(InvProtProd $investigacion_g_protprod)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InvProtProd  $inv_protprod
     * @return \Illuminate\Http\Response
     */
    public function edit(InvProtProd $investigacion_g_protprod)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InvProtProd  $inv_protprod
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_protprod)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvProtProd  $inv_protprod
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvProtProd $investigacion_g_protprod)
    {
        //dd($investigacion_g_protprod);

        $protocolo = InvProtocolo::where('id_protocolo',$investigacion_g_protprod->id_protocolo)
            ->select('inv_protocolos.*')
            ->first();
        //dd($protocolo->all());

        $investigacion_g_protprod->delete();
        Toastr::success('Producto eliminado correctamente','Exito');

        return redirect()->back()->with(["open_modal_protprod"=>$protocolo->id_protocolo,"tipo_protocolo" => $protocolo->estado]);
        //return redirect('investigacion-g-protocolo')->with(["open_modal_protprod"=>$investigacion_g_protprod->id_protocolo]);
    }
}
