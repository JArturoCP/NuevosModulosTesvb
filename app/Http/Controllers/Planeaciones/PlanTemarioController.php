<?php
namespace App\Http\Controllers\Planeaciones;
use App\Http\Controllers\Controller;
use App\Models\GnralMaterias;
use App\Models\Planeaciones\PlanTemario;
use App\Models\Planeaciones\PlanUnidade;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class PlanTemarioController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    /*function __construct()
    {
        $this->middleware('permission:Ver-Plan_Temario|Crear-Plan_Temario|Editar-Plan_Temario|Borrar-Plan_Temario',['only' => ['index']]);
        $this->middleware('permission:Crear-Plan_Temario', ['only' => ['create','store']]);
        $this->middleware('permission:Editar-Plan_Temario', ['only' => ['edit','update']]);
        $this->middleware('permission:Borrar-Plan_Temario', ['only' => ['destroy']]);
    }*/
    public function index()
    {

        $planTemarios = PlanTemario::getAll();
        $gnral_materias = GnralMaterias::all();
        // $datos_materia = PlanTemario::datos_m('$id_materia');
        return view('planeaciones.plan-temarios.index', compact('planTemarios', 'gnral_materias'))
            ->with('i', (request()->input('page', 1) - 1) * $planTemarios->perPage());
    //dd($planTemarios);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $planTemario = new PlanTemario;
        return view('plan-temarios.create', compact('planTemario'));
    }

    public function crearUnidad($id_materia){
        $datos_mat = PlanTemario::datos_m($id_materia);
        $planUnidades = PlanUnidade::porMat($id_materia);
        $unidades = new PlanUnidade();
        return redirect()->back()->with(['crear_unidad' => true,"datos_materia" => $datos_mat, "unidades" => $planUnidades]);
    }
    public function createSubtema($id_materia)
    {

    }




    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        request()->validate(PlanTemario::$rules);
        $planTemario = PlanTemario::create($request->all());
        return redirect()->route('plan-temarios.index')
            ->with('success', 'Temario Creado Correctamente');
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return Response
     */
    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        $planTemario = PlanTemario::find($id);
        return redirect("reticulas")
            ->with('edit', $planTemario);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param \App\Models\Planeaciones\PlanTemario $planTemario
     * @return Response
     */
    public function update(Request $request, PlanTemario $planTemario)
    {
        request()->validate(PlanTemario::$rules);
        $planTemario->update($request->all());
        //return redirect()->back();
        //return $this->show($planTemario->id_materia);
        return redirect()->back()->with('success', 'Temario Actualizado Correctamente');
    }

    /**
     * @param int $id
     * @return RedirectResponse
     * @throws Exception
     */
    public function destroy($id)
    {
        $planTemario = PlanTemario::find($id)->delete();
        return redirect()->route('plan-temarios.index')
            ->with('success', 'Temario Eliminado Correctamente');
    }

    public function show($id_materia)
    {
        $datos_mat = PlanTemario::datos_m($id_materia);
        $unidades = PlanTemario::temas($id_materia);
        $planUnidades = PlanUnidade::porMat($id_materia); // este metodo no retorna nada, la descripcion del mismo dice, aun no sabemos que hace XD

       // dd($datos_mat);

        //return redirect()->route('plan-temarios.  mario')->with(["datos_materia" => $datos_mat, "unidades" => $planUnidades]);
        return view("planeaciones.plan-temarios.show_temario", compact("datos_mat","planUnidades", "unidades"))->with(['showReferencias'=> true]);
        //return redirect()->back()->with(['showTemarios' => true, 'showSubtemas' => true, 'createUnidad' => true,
          //  'indexSubtemas' => true, "datos_materia" => $datos_mat, "unidades" => $planUnidades]);
            //'indexSubtemas' => true, "datos_subtemas" => $subtemas, "datos_materia" => $datos_mat, "unidades" => $planUnidades]);
    }
    public function cargaNumSesiones($id_materia){
        $datos_mat = PlanTemario::datos_m($id_materia);
        $planTemario = new PlanTemario();
        return redirect()->back()->with(['showTemarios' => true, "datos_materia" => $datos_mat]);
    }

    public function cargaCompetencia($id_materia){

        $datos_mat = PlanTemario::datos_m($id_materia);

        $planTemario = new PlanTemario();
        return redirect()->back()->with(['showTemarios' => true, "datos_materia"=> $datos_mat]);
    }

    public function cargaReferencia($id_materia){
        $datos_mat = PlanTemario::datos_m($id_materia);
        $planTemario = new PlanTemario();
        return redirect()->back()->with(['showReferencias'=> true, "datos_materia"=> $datos_mat]);
    }

    public function cargaPDF($id_materia){
        $datos_mat = PlanTemario::datos_m($id_materia);
        $planTemario = new PlanTemario();
        return redirect()->back()->with(['cargaPDF'=>true, "datos_materia" => $datos_mat]);

    }

    public function verPDF($id_materia){
        $datos_mat = PlanTemario::datos_m($id_materia);
        $planTemario = new PlanTemario();
        return redirect()->back()->with(['verPDF'=>true, "datos_materia" => $datos_mat]);

    }
    public function editaPDF($id_materia){
        $datos_mat = PlanTemario::datos_m($id_materia);
        $planTemario = new PlanTemario();
        return redirect()->back()->with(['cargaPDF'=>true, "datos_materia" => $datos_mat]);

    }

    public function guardarPDF(Request $request){
        if($request->file('enlace') != null)
        {
            $temario = PlanTemario::find($request->id_temario);
            if ($temario->enlace == null) {
                $pathPDF = $request->file('enlace')->store('files', 'public');
                PlanTemario::where('id_temario',$request->id_temario)
                ->update(['enlace' => $pathPDF]);
                return redirect()->back()->with('success', 'Archivo PDF cargado Correctamente');
            }else
            {
                $url = 'public/' . $temario->enlace;
                Storage::delete($url);
                $pathPDF = $request->file('enlace')->store('files', 'public');
                PlanTemario::where('id_temario',$request->id_temario)
                ->update(['enlace' => $pathPDF]);
                return redirect()->back()->with('success', 'Archivo PDF cargado Correctamente');
            }

        }else{
            return redirect()->back()->with('error', 'Error al cargar el archivo PDF');
        }
    }


}
