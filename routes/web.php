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

Auth::routes();
Route::resource('plan-producto',App\Http\Controllers\PlanProductoController::class);
Route::resource('plan-subtemas',App\Http\Controllers\PlanSubtemaController::class);
Route::resource('plan-estrategias',App\Http\Controllers\PlanEstrategiaController::class);
// Route::resource('informes',App\Http\Controllers\InformeController::class);
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


//Route::resource('valores_investigacion',App\Http\Controllers\InvValoresController::class);
Route::resource('investigacion-jefe-de-departamento-valor',App\Http\Controllers\Investigacion\InvValorController::class);
Route::resource('investigacion-jefe-de-depeartamento-aspecto',App\Http\Controllers\Investigacion\InvAspectoController::class);
Route::resource('investigacion-jefe-de-departamento-linea',App\Http\Controllers\Investigacion\InvLineaController::class);
Route::resource('investigacion-jefe-de-depertamento-resultado',App\Http\Controllers\Investigacion\InvResultadoController::class);
Route::resource('investigacion-general-protocolo',App\Http\Controllers\Investigacion\InvProtocoloController::class);
Route::resource('investigacion-general-convocatoria',App\Http\Controllers\Investigacion\InvConvocatoriaController::class);
Route::resource('investigacion-general-actividad',App\Http\Controllers\Investigacion\InvActividadController::class);
Route::resource('investigacion-jefe-de-departamento-productos-esperados',App\Http\Controllers\Investigacion\InvProductoseController::class);
Route::resource('investigacion-jefe-de-departamento-rol',App\Http\Controllers\Investigacion\InvRolController::class);
Route::resource('investigacion-jefe-de-departamento-protprod',App\Http\Controllers\Investigacion\InvProtprodController::class);
Route::resource('investigacion-jefe-de-departamento-evidencia',App\Http\Controllers\Investigacion\InvEvidenciaController::class);
Route::resource('investigacion-jefe-de-departamento-informe', App\Http\Controllers\investigacion\InvInformeController::class);
Route::resource('investigacion-jefe-de-departamento-comite', App\Http\Controllers\Investigacion\InvComiteController::class);

