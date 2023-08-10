<?php


//use App\Http\Controllers\PlaneacionController;
//use App\Http\Controllers\VistaDocenteController;
//use App\Http\Controllers\ReticulaController;
//use App\Http\Controllers\VistaDocenteController;
use App\Http\Controllers\HomeController;
//use Illuminate\Support\Facades\App;
//use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvValoresController;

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
    Route::resource("dias_vacaciones",PlanDiasVacacionesController::class);
    Route::resource("usuarios",UsuarioController::class);
    Route::resource('fecha_calificacion',PlanPaseCalController::class);
    Route::resource('plan-dias-no-laborale', PlanDiasNoLaboraleController::class);
Route::resource('plan-productos', PlanProductoController::class);
Route::resource('plan-encabezado', PlanEncabezadoController::class);
Route::resource('reticulas',ReticulaController::class);
Route::resource('vista_docentes',VistaDocenteController::class);
Route::resource('factores',FactoresController::class);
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
//Investigacion
    Route::resource('plan-producto', App\Http\Controllers\PlanProductoController::class);
    Route::resource('plan-subtemas', App\Http\Controllers\PlanSubtemaController::class);
    Route::resource('plan-estrategias', App\Http\Controllers\PlanEstrategiaController::class);
// Route::resource('informes',App\Http\Controllers\InformeController::class);

//investigacion View
    Route::post('investigacion-g-documento/{investigacion_g_documento}', [App\Http\Controllers\Investigacion\InvDocumentoController::class, 'download'])->name('investigacion-g-documento.download');
    Route::get('investigacion-r-evaluacionprot', [App\Http\Controllers\Investigacion\InvComiteController::class, 'evaluacionProtocolo'])->name('investigacion-r-evaluacionprot.evaluacionProtocolo');

    Route::get('investigacion-r-estructura/{investigacion_g_protocolo}', [App\Http\Controllers\Investigacion\InvComiteController::class, 'estructura'])->name('investigacion-r-estructura.evaluacionProtocolo');
    Route::post('investigacion-r-estructura/{investigacion_g_protocolo}', [App\Http\Controllers\Investigacion\InvComiteController::class, 'evaluador'])->name('investigacion-r-estructura.evaluacionSave');

    Route::post('investigacion-g-protocolo/{investigacion_g_protocolo}', [App\Http\Controllers\Investigacion\InvComiteController::class, 'resultadosestructura'])->name('investigacion-r-estructura.resultadosestructura');

    /*Route::post('investigacion-g-protocolo/{investigacion_g_protocolo}', [App\Http\Controllers\Investigacion\InvComiteController::class, 'convocatoriaTerminada'])->name('investigacion-r-estructura.convocatoriaTerminada');*/

    Route::get('investigacion-r-resultados-estructura/{investigacion_g_protocolo}', [App\Http\Controllers\Investigacion\InvComiteController::class, 'resultadostabla'])->name('investigacion-r-resultados-estructura.evaluacionProtocolo');


    Route::get('investigacion-g-cronograma/{investigacion_g_protocolo}', [App\Http\Controllers\Investigacion\InvComiteController::class, 'cronograma'])->name('investigacion-g-cronograma.cronograma');

    Route::get('investigacion-g-actividades/{investigacion_g_protocolo}', [App\Http\Controllers\Investigacion\InvActividadController::class, 'actividades'])->name('investigacion-g-actividades.protocolo');

    Route::get('investigacion-g-pdf/{investigacion_g_protocolo}', [App\Http\Controllers\Investigacion\InvActividadController::class, 'pdf'])->name('investigacion-g-pdf.protocolo');
    Route::post('investigacion-g-protocolo/investigador/{investigacion_g_protocolo}', [App\Http\Controllers\Investigacion\InvProtocoloController::class, 'investigadores'])->name('investigacion-g-protocolo.investigadores');
    Route::post('investigacion-g-protocolo/investigador-estudiante/{investigacion_g_protocolo}', [App\Http\Controllers\Investigacion\InvProtocoloController::class, 'investigadorestudiante'])->name('investigacion-g-protocolo.investigadorestudiante');
    Route::post('investigacion-g-protocolo/investigador-destroy/{investigacion_g_protocolo}', [App\Http\Controllers\Investigacion\InvProtocoloController::class, 'investigadorDestroy'])->name('investigacion-g-protocolo.investigador-destroy');
    Route::post('investigacion-g-protocolo/investigador-estudiante-destroy/{id_inv_estu}', [App\Http\Controllers\Investigacion\InvProtocoloController::class, 'investigadorestudianteDestroy'])->name('investigacion-g-protocolo.investigador-estudiante-destroy');
    Route::post('investigacion-g-convocatoria.protocoloReactivado/{investigacion_g_protocolo}', [App\Http\Controllers\Investigacion\InvComiteController::class, 'protocoloReactivado'])->name('investigacion-g-convocatoria.protocoloReactivado');


//Investigacion Controller

    Route::resource('investigacion-jd-valor', Investigacion\InvValorController::class);
    Route::resource('investigacion-jd-aspecto', Investigacion\InvAspectoController::class);
    Route::resource('investigacion-jd-linea', Investigacion\InvLineaController::class);
    Route::resource('investigacion-jd-resultado', Investigacion\InvResultadoController::class);
    Route::resource('investigacion-g-protocolo', Investigacion\InvProtocoloController::class);
    Route::resource('investigacion-g-convocatoria', Investigacion\InvConvocatoriaController::class);
<<<<<<< HEAD
    Route::resource('investigacion-g-actividad', App\Http\Controllers\Investigacion\InvActividadController::class);
    Route::resource('investigacion-jd-productose', Investigacion\InvProductoseController::class);
    Route::resource('investigacion-jd-rol', App\Http\Controllers\Investigacion\InvRolController::class);
    Route::resource('investigacion-g-protprod', App\Http\Controllers\Investigacion\InvProtprodController::class);
    Route::resource('investigacion-jd-evidencia', App\Http\Controllers\Investigacion\InvEvidenciaController::class);
    Route::resource('investigacion-jd-informe', App\Http\Controllers\Investigacion\InvInformeController::class);
=======
    Route::resource('investigacion-g-actividad', Investigacion\InvActividadController::class);
    Route::resource('investigacion-jd-productose', Investigacion\InvProductoseController::class);
    Route::resource('investigacion-jd-rol', Investigacion\InvRolController::class);
    Route::resource('investigacion-g-protprod', Investigacion\InvProtprodController::class);
    Route::resource('investigacion-jd-evidencia', Investigacion\InvEvidenciaController::class);
    Route::resource('investigacion-jd-informe', Investigacion\InvInformeController::class);
>>>>>>> d97cd704ed00312bc27d914f08a8a6d7f29e5700
    Route::resource('investigacion-jd-comite', Investigacion\InvComiteController::class);
    Route::resource('investigacion-jd-convenios', Investigacion\InvProyectoConvenioController::class);

    Route::resource('investigacion-jd-asignacionprot', Investigacion\InvAsignacionProtocoloController::class);
    Route::resource('investigacion-g-documento', Investigacion\InvDocumentoController::class);
    Route::resource('investigacion-g-investigador-e', Investigacion\InvInvestigadorexternoController::class);

    Route::resource('instituciones-jd-instituciones', Investigacion\InvInstituciones::class);
    Route::patch("send-protocolo-evaluacion/{protocolo}", [Investigacion\InvProtocoloController::class, 'sendProtocolo'])->name("sendProtocoloEvaluacion");
});

