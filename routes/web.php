<?php

use Illuminate\Support\Facades\Route;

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
Route::resource('plan-dias-no-laborale', App\Http\Controllers\PlanDiasNoLaboraleController::class);

Route::resource('plan-productos', App\Http\Controllers\PlanProductoController::class);
Route::resource('plan-encabezado', App\Http\Controllers\PlanEncabezadoController::class);
Route::resource('reticulas', App\Http\Controllers\ReticulaController::class);
Route::resource('vista_docentes', App\Http\Controllers\VistaDocenteController::class);
Route::resource('plan-temarios', App\Http\Controllers\PlanTemarioController::class);
Route::resource('plan-unidades', App\Http\Controllers\PlanUnidadeController::class);
Route::resource('plan-subtemas', App\Http\Controllers\PlanSubtemaController::class);
Route::resource('plan-sec-did', App\Http\Controllers\PlanSecuenciaDidacticaController::class);
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get("get_materias/{id_reticula}", [App\Http\Controllers\ReticulaController::class, 'getMaterias']);
Route::get("crear_unidad/{id_materia}", [App\Http\Controllers\PlanTemarioController::class, 'crearUnidad'])->name('creaunidad');
Route::get("crea_competencia/{id_materia}", [App\Http\Controllers\PlanTemarioController::class, 'cargaCompetencia'])->name('cargaCompetencia');
Route::get("crea_referencia/{id_materia}", [App\Http\Controllers\PlanTemarioController::class, 'cargaReferencia'])->name('cargaReferencia');
Route::get("Carga_PDF/{id_materia}", [App\Http\Controllers\PlanTemarioController::class, 'cargaPDF'])->name('cargaPDF');
Route::get("verPDF/{id_materia}", [App\Http\Controllers\PlanTemarioController::class, 'verPDF'])->name('verPDF');
Route::get("editaPDF/{id_materia}", [App\Http\Controllers\PlanTemarioController::class, 'editaPDF'])->name('editaPDF');
Route::POST("guardar_PDF", [App\Http\Controllers\PlanTemarioController::class, 'guardarPDF'])->name('guardarPDF');
Route::get("crear_subtema/{id_unidad}", [App\Http\Controllers\PlanSubtemaController::class, 'createSubtema'])->name('createSubtema');
Route::get('planeacion/download-pdf/{id_temario}/{grupo}', [App\Http\Controllers\PlaneacionController::class, 'downloadPdf'])->name('downloadPdf');
Route::get("getDatos_materia", [App\Http\Controllers\PlanTemarioController::class, 'getDatos']);
Route::get("datos_materia", [App\Http\Controllers\PlanTemarioController::class, 'materias_datos()']);
Route::get("get_datos_unidades", [App\Http\Controllers\PlanUnidadeController::class, 'get_datos_unidades']);
Route::get("get_carreras/{id_carreras}", [App\Http\Controllers\VistaDocenteController::class, 'Listarcarrera']);
Route::get("get_temario/{id_temario}/{grupo}", [App\Http\Controllers\VistaDocenteController::class, 'datos_matDoc']);

Route::resource('plan-estrategias', App\Http\Controllers\PlanEstrategiaController::class);
Route::resource('planeacion', App\Http\Controllers\PlaneacionController::class);
Route::resource('ControlAdmin', App\Http\Controllers\PlanControlAdminController::class);
Route::resource('ProyectoPractica', App\Http\Controllers\ProyectoPracticaController::class);


Route::get('planeacion/{id_temario}/{id_unidad}/{grupo}', [App\Http\Controllers\PlaneacionController::class, 'editPlanea'])->name('editPlaneacion');


Route::get('sistemaEvaluacion/{id_unidad}/{grupo}', [App\Http\Controllers\PlaneacionController::class, 'sistemaEva'])->name('createSisEva');
Route::get('fecha_evaluacion/{id_unidad}/{grupo}', [App\Http\Controllers\PlaneacionController::class, 'fechaEva'])->name('CreateFechaEva');
});

