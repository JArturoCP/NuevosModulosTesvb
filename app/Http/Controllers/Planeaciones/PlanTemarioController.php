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
        return view('planeaciones.plan-temarios.index', compact('planTemarios', 'gnral_materias'))
            ->with('i', (request()->input('page', 1) - 1) * $planTemarios->perPage());
    }

    public function create()
    {
        $planTemario = new PlanTemario;
        return view('plan-temarios.create', compact('planTemario'));
    }

    public function crearUnidad($id_materia)
    {
        $datos_mat = PlanTemario::datos_m($id_materia);
        $planUnidades = PlanUnidade::porMat($id_materia);

        // Guardar en la sesión para abrir el modal de creación de unidad
        return redirect()->back()->with([
            'crear_unidad' => true,
            "datos_materia" => $datos_mat,
            "unidades" => $planUnidades
        ]);
    }

    public function createSubtema($id_materia)
    {
        // Implementar la lógica necesaria para crear subtemas.
    }

    public function store(Request $request)
    {
        request()->validate(PlanTemario::$rules);
        $planTemario = PlanTemario::create($request->all());
        return redirect()->route('plan-temarios.index')
            ->with('success', 'Temario creado correctamente');
    }

    public function edit($id)
    {
        $planTemario = PlanTemario::find($id);
        return redirect("reticulas")
            ->with('edit', $planTemario);
    }

    public function update(Request $request, PlanTemario $planTemario)
    {
        request()->validate(PlanTemario::$rules);
        $planTemario->update($request->all());
        return redirect()->back()->with('success', 'Temario actualizado correctamente');
    }

    public function destroy($id)
    {
        $planTemario = PlanTemario::find($id)->delete();
        return redirect()->route('plan-temarios.index')
            ->with('success', 'Temario eliminado correctamente');
    }

    public function show($id_materia, Request $request)
    {
        $datos_mat = PlanTemario::datos_m($id_materia);
        $unidades = PlanTemario::temas($id_materia);
        $planUnidades = PlanUnidade::porMat($id_materia);

        // Obtener el ID de la unidad que debe mantenerse abierta
        $unidad_abierta = $request->session()->get('unidad_abierta', null);

        return view("planeaciones.plan-temarios.show_temario", compact("datos_mat", "planUnidades", "unidades", "unidad_abierta"))
            ->with(['showTemarios' => true]);
    }

    public function setUnidadAbierta($id_unidad, Request $request)
    {
        // Guardar el ID de la unidad abierta en la sesión
        $request->session()->put('unidad_abierta', $id_unidad);
        return response()->json(['success' => true]);
    }

    public function cargaNumSesiones($id_materia)
    {
        $datos_mat = PlanTemario::datos_m($id_materia);
        $planTemario = new PlanTemario();
        return redirect()->back()->with(['showTemarios' => true, "datos_materia" => $datos_mat]);
    }

    public function cargaCompetencia($id_materia)
    {
        $datos_mat = PlanTemario::datos_m($id_materia);
        $planTemario = new PlanTemario();
        return redirect()->back()->with(['showTemarios' => true, "datos_materia" => $datos_mat]);
    }

    public function cargaReferencia($id_materia)
    {
        $datos_mat = PlanTemario::datos_m($id_materia);
        $planTemario = new PlanTemario();
        return redirect()->back()->with(['showReferencias' => true, "datos_materia" => $datos_mat]);
    }

    public function cargaPDF($id_materia)
    {
        $datos_mat = PlanTemario::datos_m($id_materia);
        $planTemario = new PlanTemario();
        return redirect()->back()->with(['cargaPDF' => true, "datos_materia" => $datos_mat]);
    }

    public function verPDF($id_materia)
    {
        $datos_mat = PlanTemario::datos_m($id_materia);
        $planTemario = new PlanTemario();
        return redirect()->back()->with(['verPDF' => true, "datos_materia" => $datos_mat]);
    }

    public function editaPDF($id_materia, Request $request)
    {
        $datos_mat = PlanTemario::datos_m($id_materia);
        $planTemario = new PlanTemario();

        if ($request->hasFile('enlace') && $request->file('enlace')->isValid()) {
            $file = $request->file('enlace');
            $originalPath = $file->getPathname();  // Ruta original del archivo

            // Verificar que el archivo existe y es legible
            if (!file_exists($originalPath)) {
                return redirect()->back()->with(['cargaPDF' => true, "datos_materia" => $datos_mat, 'error' => 'El archivo no existe o no es legible']);
            }

            if ($file->getSize() > 2097152) { // Si el archivo es mayor a 2MB
                $compressedPath = $this->compressPDF($originalPath);

                if ($compressedPath && file_exists($compressedPath)) {
                    // Guardar el archivo comprimido
                    $pathPDF = Storage::putFileAs('files', new File($compressedPath), $file->getClientOriginalName(), 'public');
                    PlanTemario::where('id_materia', $id_materia)->update(['enlace' => $pathPDF]);

                    return redirect()->back()->with(['cargaPDF' => true, "datos_materia" => $datos_mat, 'success' => 'Archivo PDF comprimido y cargado correctamente']);
                } else {
                    return redirect()->back()->with(['cargaPDF' => true, "datos_materia" => $datos_mat, 'error' => 'Error al comprimir el archivo PDF']);
                }
            } else {
                // Si el archivo es menor o igual a 2MB, cargar directamente
                $pathPDF = $file->store('files', 'public');
                PlanTemario::where('id_materia', $id_materia)->update(['enlace' => $pathPDF]);

                return redirect()->back()->with(['cargaPDF' => true, "datos_materia" => $datos_mat, 'success' => 'Archivo PDF cargado correctamente']);
            }
        } else {
            return redirect()->back()->with(['cargaPDF' => true, "datos_materia" => $datos_mat, 'error' => 'No se seleccionó un archivo válido o no se pudo cargar']);
        }
    }



    public function guardarPDF(Request $request)
    {
        if ($request->file('enlace') != null) {
            $file = $request->file('enlace');

            if ($file->getSize() > 2097152) {
                $compressedPath = $this->compressPDF($file->getPathname());

                if ($compressedPath) {
                    $temario = PlanTemario::find($request->id_temario);
                    if ($temario->enlace == null) {
                        $pathPDF = Storage::putFileAs('files', new File($compressedPath), $file->getClientOriginalName(), 'public');
                        PlanTemario::where('id_temario', $request->id_temario)->update(['enlace' => $pathPDF]);
                    } else {
                        $url = 'public/' . $temario->enlace;
                        Storage::delete($url);
                        $pathPDF = Storage::putFileAs('files', new File($compressedPath), $file->getClientOriginalName(), 'public');
                        PlanTemario::where('id_temario', $request->id_temario)->update(['enlace' => $pathPDF]);
                    }

                    return redirect()->back()->with('success', 'Archivo PDF cargado y comprimido correctamente');
                } else {
                    return redirect()->back()->with('error', 'Error al comprimir el archivo PDF');
                }
            } else {
                $temario = PlanTemario::find($request->id_temario);
                if ($temario->enlace == null) {
                    $pathPDF = $file->store('files', 'public');
                    PlanTemario::where('id_temario', $request->id_temario)->update(['enlace' => $pathPDF]);
                } else {
                    $url = 'public/' . $temario->enlace;
                    Storage::delete($url);
                    $pathPDF = $file->store('files', 'public');
                    PlanTemario::where('id_temario', $request->id_temario)->update(['enlace' => $pathPDF]);
                }

                return redirect()->back()->with('success', 'Archivo PDF cargado correctamente');
            }
        } else {
            return redirect()->back()->with('error', 'Error al cargar el archivo PDF');
        }
    }

    public function compressPDF($path)
    {
        $compressedPath = storage_path('app/public/files/compressed_' . time() . '.pdf');
        $command = "gs -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dPDFSETTINGS=/ebook -dNOPAUSE -dQUIET -dBATCH -sOutputFile=$compressedPath $path";
        exec($command, $output, $return_var);

        if ($return_var === 0) {
            return $compressedPath;
        } else {
            return false;
        }
    }


}
