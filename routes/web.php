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
Route::resource('investigacion-valor',App\Http\Controllers\Investigacion\InvValorController::class);
Route::resource('investigacion-aspecto',App\Http\Controllers\Investigacion\AspectosController::class);
Route::resource('investigacion-linea',App\Http\Controllers\Investigacion\InvLineasController::class);
Route::resource('investigacion-resultado',App\Http\Controllers\Investigacion\InvResultadosController::class);
Route::resource('investigacion-protocolo',App\Http\Controllers\Investigacion\InvProtocolosController::class);
Route::resource('investigacion-convocatoria',App\Http\Controllers\Investigacion\InvConvocatoriasController::class);
Route::resource('investigacion-actividad',App\Http\Controllers\Investigacion\InvActividadesController::class);
Route::resource('investigacion-productose',App\Http\Controllers\Investigacion\InvProductoseController::class);
Route::resource('investigacion-rol',App\Http\Controllers\Investigacion\InvRolesController::class);
Route::resource('investigacion-protprod',App\Http\Controllers\Investigacion\InvProtprodController::class);
Route::resource('investigacion-evidencia',App\Http\Controllers\Investigacion\InvEvidenciasController::class);
Route::resource('investigacion-informe', App\Http\Controllers\investigacion\InvInformeController::class);
