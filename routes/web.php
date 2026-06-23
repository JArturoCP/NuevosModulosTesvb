<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvPregInformeController;

//use App\Http\Controllers\Planeaciones\VistaDocenteController;

//use App\Http\Controllers\Planeaciones\ReticulaController;
//use App\Http\Controllers\Planeaciones\VistaDocenteController;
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
    return redirect("home");
});


Route::get('test', function () {
    return view('layouts/test');
});

//RUTAS DE PLANEACIONES
Auth::routes();
Route::group(['middleware' => ['web','auth']], function () {
    Route::resource("roles",RolController::class);
    Route::post('logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
    Route::resource("dias_vacaciones",Planeaciones\PlanDiasVacacionesController::class);
    Route::resource("usuarios",UsuarioController::class);
    Route::resource('fecha_calificacion',Planeaciones\PlanPaseCalController::class);Route::resource('plan-dias-no-laborale', Planeaciones\PlanDiasNoLaboraleController::class);
    Route::resource('plan-productos', Planeaciones\PlanProductoController::class);
    Route::resource('plan-encabezado', Planeaciones\PlanEncabezadoController::class);
    Route::resource('reticulas',Planeaciones\ReticulaController::class);
    Route::resource('vista_docentes',Planeaciones\VistaDocenteController::class);
    Route::resource('factores',Planeaciones\FactoresController::class);
    Route::resource('fecha_calificacion',Planeaciones\PlanPaseCalController::class);
    Route::resource('plan-temarios', Planeaciones\PlanTemarioController::class);
    Route::get('plan-temarios/admin/{id_materia}', [\App\Http\Controllers\Planeaciones\PlanTemarioController::class, 'showAdmin'])
        ->name('plan-temarios.admin');
    Route::get('/materiasxreticula/{id_materia}', [\App\Http\Controllers\Planeaciones\PlanTemarioController::class, 'validarArchivoPdf'])->name('materiasxreticula');
    Route::get('/carreras-materias/{id_periodo}', [\App\Http\Controllers\Planeaciones\VistaDocenteController::class, 'materias_carreraadmin'])
        ->name('carreras.materias');
    Route::resource('plan-unidades', Planeaciones\PlanUnidadeController::class);
    Route::post('/set-unidad-abierta/{id_unidad}', [PlanTemarioController::class, 'setUnidadAbierta']);
    //Route::resource('plan-subtemas', PlanSubtemaController::class);
    //Route::post('/guardar-descripcion', [\App\Http\Controllers\Planeaciones\VistaDocenteController::class, 'guardarDescripcionDiscapacidad'])->name('guardar.descripcion');
    //Route::get('/crear-descripcion', [VistaDocenteController::class, 'mostrarFormulario'])->name('crear.descripcion');
    Route::post('/guardar-descripcion/{id_temario}/{grupo}', [\App\Http\Controllers\Planeaciones\VistaDocenteController::class, 'guardarDescripcionDiscapacidad'])->name('guardar.descripcion');
    Route::get('editar-descripcion/{id_temario}/{grupo}', [\App\Http\Controllers\Planeaciones\VistaDocenteController::class, 'editarDescripcionDiscapacidad'])->name('editar.descripcion');
    Route::put('actualizar-descripcion/{id_temario}/{grupo}', [\App\Http\Controllers\Planeaciones\VistaDocenteController::class, 'actualizarDescripcionDiscapacidad'])->name('actualizar.descripcion');
    Route::post('/guardar-descripcion-diagnostico/{id_temario}/{grupo}', [\App\Http\Controllers\Planeaciones\VistaDocenteController::class, 'guardarDescripcionDiagnostico'])->name('guardarDescripcionDiagnostico');
    Route::get('/editar-descripcion-diagnostico/{id_temario}/{grupo}', [\App\Http\Controllers\Planeaciones\VistaDocenteController::class, 'editarDescripcionDiscapacidad'])
        ->name('editar.descripcion');
    Route::put('/actualizar-descripcion-diagnostico/{id_temario}/{grupo}/{id_encabezado}', [\App\Http\Controllers\Planeaciones\VistaDocenteController::class, 'actualizarDescripcionDiagnostico'])
        ->name('actualizarDescripcionDiagnostico');
    Route::delete('/eliminar-descripcion/{id_temario}/{grupo}', [\App\Http\Controllers\Planeaciones\VistaDocenteController::class, 'eliminarDescripcion'])->name('eliminar.descripcion');
    Route::delete('/diagnostico/eliminar/{id_temario}/{grupo}', [\App\Http\Controllers\Planeaciones\VistaDocenteController::class, 'eliminarDescripcionDiagnostico'])->name('eliminar.diagnostico');
    Route::post('/guardar-indice/{id_temario}/{grupo}', [\App\Http\Controllers\Planeaciones\VistaDocenteController::class, 'guardarIndice'])->name('guardar.indice');
    Route::put('/editar-indice/{id_temario}/{grupo}', [\App\Http\Controllers\Planeaciones\VistaDocenteController::class, 'actualizarIndiceAprovechamiento'])->name('editar.indice');
    Route::delete('/indice/eliminar/{id_temario}/{grupo}', [\App\Http\Controllers\Planeaciones\VistaDocenteController::class, 'eliminarIndice'])->name('eliminar.indice');
    Route::post('/seleccionar-periodo', [HomeController::class, 'seleccionar'])->name('periodo.seleccionar');
    Route::get('/mostrar-descripcion/{id_temario}', [\App\Http\Controllers\Planeaciones\VistaDocenteController::class, 'mostrarDescripcionDiscapacidad'])->name('mostrar.descripcion');

    Route::patch('habilitarPlanearEva/{id_control_admin}',[\App\Http\Controllers\Planeaciones\VistaDocenteController::class, 'habilitarPlanearEva'])->name('habilitarPlanearEva');

    Route::resource('plan-sec-did', Planeaciones\PlansecuenciaDidacticaController::class);
    Route::resource('ejes', Planeaciones\GnralEjesController::class);
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/plan-estrategia/create', [Planeaciones\PlanEstrategiaController::class, 'create'])->name('plan-estrategias.create');
    Route::post('/plan-estrategias', 'Planeaciones\PlanEstrategiaController@store')->name('plan-estrategias.store');
    Route::get('/plan-estrategias/{id}/edit', 'Planeaciones\PlanEstrategiaController@edit')->name('plan-estrategia.edit');
    Route::patch('/plan-estrategias/{id}', 'Planeaciones\PlanEstrategiaController@update')->name('plan-estrategias.update');
    Route::get('plan-unidades/{id}/edit', [\App\Models\Planeaciones\PlanUnidade::class, 'edit'])->name('plan-unidades.edit');
    Route::get("get_materias/{id_reticula}", [\App\Http\Controllers\Planeaciones\ReticulaController::class, 'getMaterias']);

    Route::get("getMateriasG/{id_reticula}", [\App\Http\Controllers\Planeaciones\ReticulaController::class, 'getMateriasG']);

    Route::get('ver_comentarios/{id_materia}/{grupo}', [\App\Http\Controllers\Planeaciones\ReticulaController::class, 'verComentarios']);


    Route::post('actualizar_estado/{id_materia}/{grupo}/{estado}', [\App\Http\Controllers\Planeaciones\ReticulaController::class, 'actualizarEstadoEnv'])->name('actualizar_estado');

    Route::get("getDatos_materia", [\App\Http\Controllers\Planeaciones\PlanTemarioController::class, 'getDatos']);
    Route::get("datos_materia", [\App\Http\Controllers\Planeaciones\PlanTemarioController::class, 'materias_datos()']);
    Route::get("get_datos_unidades", [\App\Http\Controllers\Planeaciones\PlanUnidadeController::class, 'get_datos_unidades']);
    Route::get('get_carreras/{id_carrera}', [\App\Http\Controllers\Planeaciones\VistaDocenteController::class, 'Listarcarrera'])->name('get_carreras');

    Route::get('/admin/lista-carreras/{id_carrera}', [\App\Http\Controllers\Planeaciones\VistaDocenteController::class, 'Lista_materiasadmin'])
        ->name('admin.lista_carreras');


    Route::resource('plan-estrategia', Planeaciones\PlanEstrategiaController::class);
    Route::resource('planeacion', \App\Http\Controllers\Planeaciones\PlaneacionController::class);
    Route::post('/planeacion', [\App\Http\Controllers\Planeaciones\PlaneacionController::class, 'store'])->name('planeacion.store');
    Route::resource('ProyectoPractica', Planeaciones\ProyectoPracticaController::class);
    Route::get("get_temario/{id_temario}/{grupo}/{id_encabezado}", [\App\Http\Controllers\Planeaciones\VistaDocenteController::class, 'datos_matDoc']);
    Route::get("crea_competencia/{id_materia}", [\App\Http\Controllers\Planeaciones\PlanTemarioController::class, 'cargaCompetencia'])->name('cargaCompetencia');
    Route::get("crea_referencia/{id_materia}", [\App\Http\Controllers\Planeaciones\PlanTemarioController::class, 'cargaReferencia'])->name('cargaReferencia');
    Route::get("Carga_PDF/{id_materia}", [\App\Http\Controllers\Planeaciones\PlanTemarioController::class, 'cargaPDF'])->name('cargaPDF');
    Route::POST("guardar_PDF", [\App\Http\Controllers\Planeaciones\PlanTemarioController::class, 'guardarPDF'])->name('guardarPDF');
    Route::get("verPDF/{id_materia}", [\App\Http\Controllers\Planeaciones\PlanTemarioController::class, 'verPDF'])->name('verPDF');
    Route::get("crear_subtema/{id_unidad}", [\App\Http\Controllers\Planeaciones\PlanSubtemaController::class, 'createSubtema'])->name('createSubtema');
    Route::get("editaPDF/{id_materia}", [\App\Http\Controllers\Planeaciones\PlanTemarioController::class, 'editaPDF'])->name('editaPDF');
    Route::resource('ControlAdmin', Planeaciones\PlanControlAdminController::class);
    Route::get("crear_unidad/{id_materia}", [\App\Http\Controllers\Planeaciones\PlanTemarioController::class, 'crearUnidad'])->name('creaunidad');
    Route::get('planeacion/download-pdf/{id_temario}/{grupo}', [\App\Http\Controllers\Planeaciones\PlaneacionController::class, 'downloadPdf'])->name('downloadPdf');
    Route::get('planeacion/{id_temario}/{id_unidad}/{grupo}/{id_encabezado}', [\App\Http\Controllers\Planeaciones\PlaneacionController::class, 'editPlanea'])->name('editPlaneacion');
Route::post('planeacion/{id_temario}/{id_unidad}/{grupo}/{id_encabezado}/{id_secuencia}', [\App\Http\Controllers\Planeaciones\PlaneacionController::class, 'updatePlanea'])->name('updatePlaneacion');
Route::patch('planeacion/{id_temario}/{grupo}/{id_encabezado}', [\App\Http\Controllers\Planeaciones\PlaneacionController::class,'ActualizarSesion'])->name('actualizarSesion');
    Route::get('sistemaEvaluacion/create/{id_unidad}/{grupo}/{id_temario}/{id_encabezado}', [\App\Http\Controllers\Planeaciones\PlansecuenciaDidacticaController::class, 'create'])->name('createSisEva');
    Route::get('/plan-sec-did/edit/{id_unidad}/{grupo}/{id_encabezado}', [\App\Http\Controllers\Planeaciones\PlansecuenciaDidacticaController::class, 'edit'])->name('plan-sec-did.edit');
    Route::put('/plan-sec-did/update', [\App\Http\Controllers\Planeaciones\PlansecuenciaDidacticaController::class, 'update'])->name('plan-sec-did.update');
    Route::get('analisisContexto/{id_unidad}/{grupo}',[\App\Http\Controllers\Planeaciones\VistaDocenteController::class, 'createAnalisis']);
    Route::get('fecha_evaluacion/{id_unidad}/{grupo}/{id_encabezado}', [\App\Http\Controllers\Planeaciones\PlaneacionController::class, 'fechaEva'])->name('CreateFechaEva');
    //Route::get('planeacion/{id_temario}/{id_unidad}/{grupo}/{id_encabezado}', [\App\Http\Controllers\Planeaciones\PlaneacionController::class, 'editPlanea'])->name('editPlaneacion');
    Route::patch('/plan-estrategias/{id}', 'Planeaciones\PlanEstrategiaController@update')->name('plan-estrategias.update');
    Route::put('/plan-estrategias/{planEstrategia}', 'Planeaciones\PlanEstrategiaController@update')->name('plan-estrategias.update');
    Route::delete('/eliminar-sistema-evaluacion', [\App\Http\Controllers\Planeaciones\PlansecuenciaDidacticaController::class, 'destroy'])->name('eliminarSistemaEvaluacion');
    Route::delete('/eliminar-sesion/{id}', [\App\Http\Controllers\Planeaciones\PlansecuenciaDidacticaController::class, 'destroySesion'])->name('eliminar-sesion');
    //Route::get('plan_proyecto_practicas/{id}/edit', [Planeaciones\ProyectoPracticaController::class, 'edit'])->name('plan_proyecto_practicas.edit');
    Route::get('/plan_proyecto_practicas/{id}/edit', [Planeaciones\ProyectoPracticaController::class, 'edit'])->name('plan_proyecto_practicas.edit');
    Route::get('get_temario/{id_temario}/{grupo}', [\App\Http\Controllers\Planeaciones\VistaDocenteController::class, 'datos_matDoc'])->name('get_temario');
    Route::get('verpdfadmin/{id_temario}/{grupo}', [\App\Http\Controllers\Planeaciones\VistaDocenteController::class, 'datos_matadmin']);
    Route::resource('plan_proyecto_practicas', Planeaciones\ProyectoPracticaController::class);
    Route::delete('/evaluacion/{id}', [VistaDocenteController::class, 'destroyFecha'])->name('evaluacion.destroy');
    Route::post('/cargar-pdf/{id_temario}/{grupo}', 'Planeaciones\VistaDocenteController@cargarPdf')->name('cargar.pdf');
    Route::get('/ver-pdf/{id_temario}/{grupo}', 'Planeaciones\VistaDocenteController@verPdf')->name('ver.pdf');
    Route::post('/editar-pdf/{id_temario}/{grupo}', 'Planeaciones\VistaDocenteController@editarPdf')->name('editar.pdf');
    Route::post('/borrar-pdf/{id_temario}/{grupo}', 'Planeaciones\VistaDocenteController@borrarPdf')->name('borrar.pdf');
//  Route::resource('plan-producto', App\Http\Controllers\Planeaciones\PlanProductoController::class);
    Route::resource('plan-subtemas', Planeaciones\PlanSubtemaController::class);
    Route::resource('plan-estrategias', Planeaciones\PlanEstrategiaController::class);

    Route::post('download_pdf/{id_materia}/{grupoID}', [\App\Http\Controllers\Planeaciones\PlaneacionController::class, 'downloadPdf'])->name('downloadPdf');

    Route::post('/register-pdf', [\App\Http\Controllers\Planeaciones\PlaneacionController::class, 'registerPdf'])->name('registerPdf');
    Route::post('download_pdf/{id_materia}/{grupoID}', [\App\Http\Controllers\Planeaciones\PlaneacionController::class, 'downloadPdf'])->name('enviarpdf');
    /**/Route::get('generate_pdf/{id_materia}/{grupoID}', [\App\Http\Controllers\Planeaciones\PlaneacionController::class, 'generatePdf'])->name('generatePdf');
    /**///Route::post('generate_pdf/{id_materia}/{grupoID}', [\App\Http\Controllers\Planeaciones\PlaneacionController::class, 'generatePdf'])->name('generatePdf');

    Route::get('reticulas/materiasxreticula/{id_carrera}', [\App\Http\Controllers\Planeaciones\ReticulaController::class, 'indexaprobar'])->name('reticulas.materiasxreticula');


    Route::get('ver_pdf/{id_materia}/{grupo}', function ($id_materia, $grupo) {
        $pdf = \App\Models\Pdf::where('id_materia', $id_materia)
            ->where('id_grupo', $grupo)
            ->first();

        if ($pdf) {
            return response()->file(storage_path('app/' . $pdf->file_path));
        } else {
            return redirect()->back()->with('error', 'PDF no encontrado para esta materia y grupo');
        }
    });

    Route::resource('plan-eventos-sesion', Planeaciones\PlanEventosController::class);




    //RUTAS PROTOCOLOS INVESTIGACION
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
    Route::delete('investigacion-g-protocolo/investigador-destroy/{investigacion_g_protocolo}', [App\Http\Controllers\Investigacion\InvProtocoloController::class, 'investigadorDestroy'])->name('investigacion-g-protocolo.investigador-destroy');
    Route::post('investigacion-g-protocolo/investigador-estudiante-destroy/{id_inv_estu}', [App\Http\Controllers\Investigacion\InvProtocoloController::class, 'investigadorestudianteDestroy'])->name('investigacion-g-protocolo.investigador-estudiante-destroy');
    Route::post('investigacion-g-convocatoria.protocoloReactivado/{investigacion_g_protocolo}', [App\Http\Controllers\Investigacion\InvComiteController::class, 'protocoloReactivado'])->name('investigacion-g-convocatoria.protocoloReactivado');
    Route::resource('investigacion-g-convocatoria', InvConvocatoriaController::class);

    //URL
    Route::put('/investigacion-g-protocolo/{id}/solicitar_ampliacion', [App\Http\Controllers\Investigacion\InvProtocoloController::class, 'solicitarAmpliacion'])->name('investigacion-g-protocolo.solicitar_ampliacion');
    Route::put('/resumen-protocolos/{id}/evaluar_protocolo', [App\Http\Controllers\Investigacion\InvResumenController::class, 'evaluarProtocolo'])->name('resumen-protocolos.evaluar_protocolo');
    //Route::post('investigacion-jd-informe',App\Http\Controllers\Investigacion\InvInformeController::class)



//Investigacion Controller




    Route::resource('investigacion-jd-valor', Investigacion\InvValorController::class);
    Route::resource('investigacion-jd-aspecto', Investigacion\InvAspectoController::class);
    Route::resource('investigacion-jd-linea', Investigacion\InvLineaController::class);
    Route::resource('investigacion-jd-resultado', Investigacion\InvResultadoController::class);
    Route::resource('investigacion-g-protocolo', Investigacion\InvProtocoloController::class);
    Route::resource('investigacion-g-convocatoria', Investigacion\InvConvocatoriaController::class);

    Route::resource('investigacion-g-actividad', Investigacion\InvActividadController::class);
    Route::resource('investigacion-jd-productose', Investigacion\InvProductoseController::class);
    Route::resource('investigacion-jd-rol', Investigacion\InvRolController::class);
    Route::resource('investigacion-g-protprod', Investigacion\InvProtprodController::class);
    Route::resource('investigacion-jd-evidencia', Investigacion\InvEvidenciaController::class);
    Route::resource('investigacion-jd-informe', Investigacion\InvInformeController::class);
    Route::resource('investigacion-jd-comite', Investigacion\InvComiteController::class);
    Route::resource('investigacion-jd-convenios', Investigacion\InvProyectoConvenioController::class);

    Route::resource('investigacion-jd-horasPro',Investigacion\InvHorasPropuestasController::class);

    Route::resource('investigacion-jd-asignacionprot', Investigacion\InvAsignacionProtocoloController::class);
    Route::resource('investigacion-g-documento', Investigacion\InvDocumentoController::class);
    Route::resource('investigacion-g-investigador-e', Investigacion\InvInvestigadorexternoController::class);

    Route::resource('resumen-protocolos',Investigacion\InvResumenController::class);

    Route::resource('instituciones-jd-instituciones', Investigacion\InvInstituciones::class);
    Route::patch("send-protocolo-evaluacion/{protocolo}", [App\Http\Controllers\Investigacion\InvProtocoloController::class, 'sendProtocolo'])->name("sendProtocoloEvaluacion");

    //Route::get('investigacion/seguimientos', [\App\Http\Controllers\SeguimientoController::class, 'index']);
    //Route::get('investigacion/seguimientos', 'Investigacion\InvSeguimientoController@index')->name('investigacion.seguimientos.index');
    Route::resource('seguimiento-protocolo',Investigacion\InvSeguimientoController::class);

    Route::resource('periodos-informes',Investigacion\InvPeriodoEnvioInfController::class);
    Route::get('/reticulasrevision', [\App\Http\Controllers\Planeaciones\ReticulaController::class, 'indexAdmin'])->name('reticulas.indexAdmin');
    Route::get('/carreras/{id}/reticulas', [CarreraController::class, 'mostrarReticulas'])->name('carreras.reticulas');
    Route::get('/reticulas-revision', [\App\Http\Controllers\Planeaciones\ReticulaController::class, 'getreticulas'])->name('reticulas.revision');
    Route::get('/carreras/{id}/reticulas', [\App\Http\Controllers\Planeaciones\ReticulaController::class, 'getReticulasByCarrera'])->name('reticulas.byCarrera');
    Route::get('/reticula/{id_reticula}/materias', [\App\Http\Controllers\Planeaciones\ReticulaController::class, 'getMateriasPorReticula'])->name('materias.revision');
    Route::get('/reticulas/detalle/{id_reticula}', [\App\Http\Controllers\Planeaciones\ReticulaController::class, 'getMateriasPorReticula'])->name('reticulas.detalle');

    //RUTAS PARA LOS PDF DE INFORMES Y RESULTADO DE EVALUACIÓN DE PROTOCOLOS
    //Route::resource('investigacion-generarpdf',Investigacion\InvGenerarPDFController::class);
    Route::get('generarpdf/pdfinforme/{id}', [App\Http\Controllers\Investigacion\InvGenerarPDFController::class, 'pdfinforme'])->name('generarpdf/pdfinforme');
    Route::get('generarpdf/pdfevaluacion/{id}', [App\Http\Controllers\Investigacion\InvGenerarPDFController::class, 'pdfevaluacion'])->name('generarpdf/pdfevaluacion');
    Route::get('generarpdf/pdfinformetecnico/{id}', [App\Http\Controllers\Investigacion\InvGenerarPDFController::class, 'pdfinformetecnico'])->name('generarpdf/pdfinformetecnico');
    Route::get('generarpdf/pdfprotocolovigencia/{id}', [App\Http\Controllers\Investigacion\InvGenerarPDFController::class, 'pdfprotocolovigencia'])->name('generarpdf/pdfprotocolovigencia');
    Route::get('generarpdf/pdfEvaluacionProtocolo/{id}', [App\Http\Controllers\Investigacion\InvGenerarPDFController::class, 'pdfEvaluacionProtocolo'])->name('generarpdf/pdfEvaluacionProtocolo');

    //Route::resource('investigacion/asignacion-evaluaciones', Investigacion\InvAsignarInformerController::class);
    //Route::get('investigacion/asignacion-evaluaciones', [AsignarInformeController::class, 'index'])->name('investigacion.asignacion-evaluaciones.index');

    Route::get('investigacion/asignacion-evaluaciones', 'Investigacion\InvAsignarInformeController@index')->name('investigacion.asignacion-evaluaciones.index');
    Route::delete('/asignacion-evaluaciones/{id}', 'Investigacion\InvAsignarInformeController@destroy')->name('investigacion.asignacion-evaluaciones.destroy');
    Route::get('investigacion/asignacion-evaluaciones/evaluacion', 'Investigacion\InvEvaluarInformeController@index')->name('investigacion.asignacion-evaluaciones.evaluacion');
    //Route::resource('investigacion.asignacion-evaluaciones', AsignarInformeController::class);

    Route::post('/investigacion/asignacion-evaluaciones', 'Investigacion\InvAsignarInformeController@store')
        ->name('investigacion.asignacion-evaluaciones.store');


    Route::resource('preguntas-informe', Investigacion\InvPregInformeController::class);

    Route::resource('investigacion-resultados-informe', Investigacion\InvResultadoInformeController::class);
    //Route::get('investigacion/seguimientos/resultado', 'Investigacion\InvResultadoInformeController@index')->name('investigacion.seguimientos.resultado');
    Route::get('/investigacion/seguimientos/resultado', 'InvResultadoInformeController@index')->name('investigacion.seguimientos.resultado');
    Route::post(
        'planeaciones/cambiar-estado/{id_plan_encabezado}',
        [\App\Http\Controllers\Planeaciones\ReticulaController::class, 'cambiarEstadoPlaneacion']
    )->name('planeaciones.cambiar_estado');
});


