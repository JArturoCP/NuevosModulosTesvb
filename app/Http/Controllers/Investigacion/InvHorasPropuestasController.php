<?php

namespace App\Http\Controllers\Investigacion;
use App\Models\investigacion\InvHoraPropuesta;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Models\GnralPeriodo;
use App\Models\investigacion\InvInvestigador;
use App\Models\investigacion\InvProtocolo;

class InvHorasPropuestasController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:Investigacion Horas Propuestas Ver|Investigacion Horas Propuestas Crear|Investigacion Horas Propuestas Editar|Investigacion Horas Propuestas Borrar', ['only' => ['index']]);
        $this->middleware('permission:Investigacion Horas Propuestas Crear', ['only' => ['create', 'store']]);
        $this->middleware('permission:Investigacion Horas Propuestas Editar', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Investigacion Horas Propuestas Borrar', ['only' => ['destroy']]);
    }

    public function index()
    {
        $periodoVigente=GnralPeriodo::find(session()->get("id_periodo"));
        //dd($periodoVigente);
        $investigadores= InvInvestigador::join("inv_protocolos","inv_protocolos.id_investigador","inv_investigadores.id_investigador")
            ->join("users","users.id","inv_investigadores.id_usuario")
            ->join("gnral_personales","gnral_personales.tipo_usuario","users.id")
            ->where("inv_protocolos.estado",5)
            ->where("inv_protocolos.f_fin",'>',$periodoVigente->fecha_termino)

            ->whereNull("inv_protocolos.deleted_at")
            ->groupBy("gnral_personales.nombre", "inv_investigadores.id_investigador")
            ->select("gnral_personales.nombre", "inv_investigadores.id_investigador","inv_investigadores.id_investigador")
            ->get();
      //  dd($investigadores);

        return view('investigacion.horas_propuestas.index',
            [   'investigadores' => $investigadores,
               // 'proyectos'=> $proyectos,
        ],compact("investigadores",));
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
       // dd($request->all());

        $request->validate([
            "totalHoras.*"    => "required",
            //"comentario"    => "required|array|min:22",
        ]);
        foreach($request->totalHoras as $key => $valore) {
            //Aspectos a Evaluar del protocolo
            $reg=InvHoraPropuesta::firstOrCreate([
                'id_investigador'=>$key,
                'id_periodo'=>session()->get("id_periodo"),
            ]);
            $reg->update([
                'cantidad_horas'=>$valore,
            ]);
        }
        //dd($request->all());
        Toastr::success('Registro eliminado correctamente','Exito');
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

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InvInstitucion $investigacion_g_institucions)
    {

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvInstitucion $investigacion_g_institucions)
    {

    }
}
