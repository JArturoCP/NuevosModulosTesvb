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
use Illuminate\Http\File;

class PlanTemarioController extends Controller
{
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

        return redirect()->back()->with([
            'crear_unidad' => true,
            "datos_materia" => $datos_mat,
            "unidades" => $planUnidades
        ]);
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
        return view('plan-temarios.edit', compact('planTemario'));
    }

    public function update(Request $request, PlanTemario $planTemario)
    {
        request()->validate(PlanTemario::$rules);

        $this->guardarPDF($request); // Llama a la función guardarPDF que incluye compresión
        $planTemario->update($request->all());

        return redirect()->back()->with('success', 'Temario actualizado correctamente');
    }

    public function destroy($id)
    {
        $planTemario = PlanTemario::find($id)->delete();
        return redirect()->route('plan-temarios.index')
            ->with('success', 'Temario eliminado correctamente');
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
