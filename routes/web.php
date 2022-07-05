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
Route::resource('valores',App\Http\Controllers\InvValoresController::class);
Route::resource('aspectos',App\Http\Controllers\AspectosController::class);
Route::resource('lineas',App\Http\Controllers\InvLineasController::class);
Route::resource('resultados',App\Http\Controllers\InvResultadosController::class);
Route::resource('protocolos',App\Http\Controllers\InvProtocolosController::class);
Route::resource('convocatorias',App\Http\Controllers\InvConvocatoriasController::class);
Route::resource('actividades',App\Http\Controllers\InvActividadesController::class);
Route::resource('productose',App\Http\Controllers\InvProductoseController::class);
Route::resource('roles',App\Http\Controllers\InvRolesController::class);
Route::resource('protprod',App\Http\Controllers\InvProtprodController::class);
Route::resource('evidencias',App\Http\Controllers\InvEvidenciasController::class);
Route::resource('investigacion-informe',App\Http\Controllers\InvInformeController::class);
