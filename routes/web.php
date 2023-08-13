<?php

//use App\Http\Controllers\PlaneacionController;
//use App\Http\Controllers\VistaDocenteController;

//use App\Http\Controllers\ReticulaController;
//use App\Http\Controllers\VistaDocenteController;
use App\Http\Controllers\HomeController;
//use Illuminate\Support\Facades\App;
//use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('/auth/login');
});
Auth::routes();
Route::group(['middleware' => ['web']], function () {
    Route::resource("roles",RolController::class);
    Route::post('logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
    Route::resource("dias_vacaciones",PlanDiasVacacionesController::class);
    Route::resource("usuarios",UsuarioController::class);
    Route::resource('fecha_calificacion',PlanPaseCalController::class);Route::resource('plan-dias-no-laborale', PlanDiasNoLaboraleController::class);
    Route::resource('plan-productos', PlanProductoController::class);
    Route::resource('plan-encabezado', PlanEncabezadoController::class);
    Route::resource('reticulas',ReticulaController::class);
    Route::resource('vista_docentes',VistaDocenteController::class);
    Route::resource('factores',FactoresController::class);
    Route::resource('fecha_calificacion',PlanPaseCalController::class);
    Route::resource('plan-temarios', PlanTemarioController::class);
    Route::resource('plan-unidades', PlanUnidadeController::class);
    Route::resource('plan-subtemas', PlanSubtemaController::class);
    Route::resource('plan-sec-did', PlanSecuenciaDidacticaController::class);
    Route::resource('ejes', GnralEjesController::class);
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get("get_materias/{id_reticula}", [\App\Http\Controllers\ReticulaController::class, 'getMaterias']);
    Route::get("getDatos_materia", [\App\Http\Controllers\PlanTemarioController::class, 'getDatos']);
    Route::get("datos_materia", [\App\Http\Controllers\PlanTemarioController::class, 'materias_datos()']);
    Route::get("get_datos_unidades", [App\Http\Controllers\PlanUnidadeController::class, 'get_datos_unidades']);
    Route::get("get_carreras/{id_carreras}", [\App\Http\Controllers\VistaDocenteController::class, 'Listarcarrera']);
    Route::resource('plan-estrategias', PlanEstrategiaController::class);
    Route::resource('planeacion', PlaneacionController::class);
    Route::resource('ProyectoPractica', ProyectoPracticaController::class);




    Route::get("get_temario/{id_temario}/{grupo}", [\App\Http\Controllers\VistaDocenteController::class, 'datos_matDoc']);
    Route::get("crea_competencia/{id_materia}", [\App\Http\Controllers\PlanTemarioController::class, 'cargaCompetencia'])->name('cargaCompetencia');
    Route::get("crea_referencia/{id_materia}", [\App\Http\Controllers\PlanTemarioController::class, 'cargaReferencia'])->name('cargaReferencia');
    Route::get("Carga_PDF/{id_materia}", [\App\Http\Controllers\PlanTemarioController::class, 'cargaPDF'])->name('cargaPDF');
    Route::POST("guardar_PDF", [\App\Http\Controllers\PlanTemarioController::class, 'guardarPDF'])->name('guardarPDF');
    Route::get("verPDF/{id_materia}", [\App\Http\Controllers\PlanTemarioController::class, 'verPDF'])->name('verPDF');
    Route::get("crear_subtema/{id_unidad}", [\App\Http\Controllers\PlanSubtemaController::class, 'createSubtema'])->name('createSubtema');
    Route::get("editaPDF/{id_materia}", [\App\Http\Controllers\PlanTemarioController::class, 'editaPDF'])->name('editaPDF');
    Route::resource('ControlAdmin', PlanControlAdminController::class);
    Route::get("crear_unidad/{id_materia}", [\App\Http\Controllers\PlanTemarioController::class, 'crearUnidad'])->name('creaunidad');
    Route::get('planeacion/download-pdf/{id_temario}/{grupo}', [\App\Http\Controllers\PlaneacionController::class, 'downloadPdf'])->name('downloadPdf');
    Route::get('planeacion/{id_temario}/{id_unidad}/{grupo}', [\App\Http\Controllers\PlaneacionController::class, 'editPlanea'])->name('editPlaneacion');
    Route::get('sistemaEvaluacion/{id_unidad}/{grupo}', [\App\Http\Controllers\PlaneacionController::class, 'sistemaEva'])->name('createSisEva');
//Route::get('sistemaEvaluacion/{id_unidad}/{grupo}', [\App\Http\Controllers\PlaneacionController::class, 'DeletesistemaEva'])->name('DeleteSisEva');
    Route::get('analisisContexto/{id_unidad}/{grupo}',[App\Http\Controllers\VistaDocenteController::class, 'createAnalisis']);
    Route::get('fecha_evaluacion/{id_unidad}/{grupo}', [\App\Http\Controllers\PlaneacionController::class, 'fechaEva'])->name('CreateFechaEva');
});



