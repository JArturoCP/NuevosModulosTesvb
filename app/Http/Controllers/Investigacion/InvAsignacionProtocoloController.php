<?php

namespace App\Http\Controllers\Investigacion;
use App\Http\Controllers\Controller;
use App\Models\investigacion\InvComite;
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
    public function index()
    {

        //$comite = InvInvestigador::where('id_rol','2')->get();
        //$comite_count = $comite->asignacionEvaluacion->count();
        $protocolos = InvProtocolo::join("inv_asignaeva","inv_asignaeva.propietario_id","=","inv_protocolos.id_protocolo")//propietario_id=id_protocolo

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
        ->select("inv_protocolos.*")
            ->get();

        //dd($protocolos)
        $investigadores = InvComite::where('vigencia_fin','>=', now())->get();

<<<<<<< HEAD
$investi = InvComite::where('vigencia_fin', '>=', now())->first()?? new InvComite();
=======
        $investi = InvComite::where('vigencia_fin', '>=', now())->first()?? new InvComite();

        $inv = InvInvestigador::find($investi->investigador);
//        $investi = InvComite::where('vigencia_fin', '>=', now())->first();
        //dd($investigadores);
>>>>>>> c1eb50c92b6983bfb8049c64dc679517597d2297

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
        $investi = InvComite::where('vigencia_fin','>=', now())->first();
        //dd($investigadores);
        $inv = InvInvestigador::find($investi->investigador)->first();
        $request->validate([
            'id_investigador' => 'required'
        ]);

        if($inv->id_investigador == $request->id_investigador){
            InvAsignaeva::create([
                'propietario_id' => $request->id_protocolo,
                'propietario_type' => 'App\Models\investigacion\InvProtocolo',
                'id_investigador' => $request->id_investigador
            ]);
            Toastr::success('El protocolo ha sido asignado correctamente','Exito');

        }
        else{
            Toastr::warning('El registro no puede ser completado, el responsable del proyecto no puede ser el revisior');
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
