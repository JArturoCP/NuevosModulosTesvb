<?php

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


//Planeaciones
Route::middleware('auth')->group(function () {

    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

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

    Route::resource('investigacion-jd-valor', App\Http\Controllers\Investigacion\InvValorController::class);
    Route::resource('investigacion-jd-aspecto', App\Http\Controllers\Investigacion\InvAspectoController::class);
    Route::resource('investigacion-jd-linea', App\Http\Controllers\Investigacion\InvLineaController::class);
    Route::resource('investigacion-jd-resultado', App\Http\Controllers\Investigacion\InvResultadoController::class);
    Route::resource('investigacion-g-protocolo', App\Http\Controllers\Investigacion\InvProtocoloController::class);
    Route::resource('investigacion-g-convocatoria', App\Http\Controllers\Investigacion\InvConvocatoriaController::class);
    Route::resource('investigacion-g-actividad', App\Http\Controllers\Investigacion\InvActividadController::class);
    Route::resource('investigacion-jd-productose', App\Http\Controllers\Investigacion\InvProductoseController::class);
    Route::resource('investigacion-jd-rol', App\Http\Controllers\Investigacion\InvRolController::class);
    Route::resource('investigacion-g-protprod', App\Http\Controllers\Investigacion\InvProtprodController::class);
    Route::resource('investigacion-jd-evidencia', App\Http\Controllers\Investigacion\InvEvidenciaController::class);
    Route::resource('investigacion-jd-informe', App\Http\Controllers\investigacion\InvInformeController::class);
    Route::resource('investigacion-jd-comite', App\Http\Controllers\Investigacion\InvComiteController::class);
    Route::resource('investigacion-jd-convenios', App\Http\Controllers\Investigacion\InvProyectoConvenioController::class);

    Route::resource('investigacion-jd-asignacionprot', App\Http\Controllers\Investigacion\InvAsignacionProtocoloController::class);
    Route::resource('investigacion-g-documento', App\Http\Controllers\Investigacion\InvDocumentoController::class);
    Route::resource('investigacion-g-investigador-e', App\Http\Controllers\Investigacion\InvInvestigadorexternoController::class);

    Route::resource('instituciones-jd-instituciones', App\Http\Controllers\Investigacion\InvInstituciones::class);
    Route::patch("send-protocolo-evaluacion/{protocolo}", [App\Http\Controllers\Investigacion\InvProtocoloController::class, 'sendProtocolo'])->name("sendProtocoloEvaluacion");
});

Auth::routes();

Route::get('/logout', function () {
    auth()->logout();
    return redirect('/');
})->name('logout');

