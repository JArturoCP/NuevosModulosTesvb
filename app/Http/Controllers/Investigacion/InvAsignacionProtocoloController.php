<?php

namespace App\Http\Controllers\Investigacion;
use App\Http\Controllers\Controller;
use App\Models\investigacion\InvComite;
use App\Models\investigacion\InvEvaluacion;
use App\Models\investigacion\InvProtocolo;
use App\Models\investigacion\InvAsignaeva;
use App\Models\investigacion\InvInvestigador;
use Brian2694\Toastr\Facades\Toastr;

use Illuminate\Http\Request;

class InvAsignacionProtocoloController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     * Función que retorna vista principal para
     * que el jefe de comite asigne qué miembro
     * del comite evaluará un protocolo determinado
     * Se muestran solo aquellos protocolos que no
     * tengan asignado un evaluador.
     */

    function __construct()
    {
        $this->middleware('permission:Investigacion Ver Asignacion Protocolo|Investigacion Crear Asignacion Protocolo|Investigacion Editar Asignacion Protocolo|Investigacion Borrar Asignacion Protocolo|Investigacion Ver Asignacion Protocolo', ['only' => ['index']]);
        $this->middleware('permission:Investigacion Crear Asignacion Protocolo', ['only' => ['create', 'store']]);
        $this->middleware('permission:Investigacion Editar Asignacion Protocolo', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Investigacion Borrar Asignacion Protocolo', ['only' => ['destroy']]);
    }


    public function index()
    {

        //$comite = InvInvestigador::where('id_rol','2')->get();
        //$comite_count = $comite->asignacionEvaluacion->count();

        $protocolos= InvProtocolo::where("estado",3)
           // ->get();
        //$protocolos = InvProtocolo::join("inv_asignaeva","inv_asignaeva.propietario_id","=","inv_protocolos.id_protocolo")//propietario_id=id_protocolo

        //join("inv_investigadores","inv_investigadores.id_investigador","inv_protocolos.id_investigador")

        //->join("users","inv_investigadores.id_usuario","users.id")
        //->where("users.id",auth()->user()->id)
        ->select("inv_protocolos.*")
            ->get();

        //$protocolos = InvProtocolo::all();
        $SinAsignar= InvProtocolo::whereNotIn("id_protocolo",InvAsignaeva::all()->pluck("propietario_id"))//propietario_id=id_protocolo

        //join("inv_investigadores","inv_investigadores.id_investigador","inv_protocolos.id_investigador")

        //->join("users","inv_investigadores.id_usuario","users.id")
        //->where("users.id",auth()->user()->id)
            ->where("inv_protocolos.estado",2)
        ->select("inv_protocolos.*")
            ->get();


        $investigadores = InvComite::where('vigencia_fin','>=', now())
            ->join('inv_investigadores','inv_investigadores.id_investigador','inv_comite.id_investigador')
            ->join('users','users.id','inv_investigadores.id_usuario')
            ->join('gnral_personales','gnral_personales.tipo_usuario','users.id')
            ->get();
        $investi = InvComite::where('vigencia_fin', '>=', now())->first()?? new InvComite();


//        $investi = InvComite::where('vigencia_fin', '>=', now())->first();


        $inv = InvInvestigador::find($investi->investigador);

        //$investigadores = InvInvestigador::where('id_rol', 3)->get();
        //dd($investigadores);
        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
        ];
        return view('investigacion.asignacion-protocolos.index',
            ['breadcrumbs' => $breadcrumbs,
                'protocolos' => $protocolos,
                'SinAsignar' => $SinAsignar,
                'investigadores' => $investigadores,
                'inv' => $inv,
                //'$comite_count' => $comite_count
            ]);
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
     * Función que garda los cambios en la tabla
     * inv_asignaeva para indicar los protocolos
     * que evalua un investigador miembro del comité
     */
    public function store(Request $request)
    {
       //dd($request->all());
        $invComite = InvComite::where('vigencia_fin','>=', now())
            ->where('id_comite',$request->id_investigador)
            ->first();
        //dd($invComite);
        $protocolo=InvProtocolo::where("id_protocolo",$request->id_protocolo)
            ->where("id_investigador",$invComite->id_investigador)
            ->count();
       // dd($protocolo);

        //$inv = InvInvestigador::find($investi->investigador)->first();
        $request->validate([
            'id_investigador' => 'required'
        ]);
     //   dd($request->validate());

        if($protocolo==0){
            InvEvaluacion::firstOrcreate([
                "id_protocolo"=>$request->id_protocolo,
                "id_comite"=>$request->id_investigador,
            ]);
            $protocolo=InvProtocolo::find($request->id_protocolo);
            $protocolo->update([
                "estado"=>3
                ]);


            /*
            InvAsignaeva::create([
                'propietario_id' => $request->id_protocolo,
                'propietario_type' => 'App\Models\investigacion\InvProtocolo',
                'id_investigador' => $request->id_investigador
            ]);*/
            Toastr::success('El protocolo ha sido asignado correctamente','Exito');

        }//Aqui nos muestra un error en la validacion del combobox
        else{
            Toastr::warning('El registro no puede ser completado, el responsable del proyecto no puede ser el revision');
        }
        // dd($request->all());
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
    public function destroy($id)
    {
        //
    }
}
