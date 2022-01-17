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
Route::resource('plan-dias-no-laborale', App\Http\Controllers\PlanDiasNoLaboraleController::class);
Route::resource('plan-estrategias', App\Http\Controllers\PlanEstrategiaController::class);
Route::resource('plan-productos', App\Http\Controllers\PlanProductoController::class);
Route::resource('plan-encabezado', App\Http\Controllers\PlanEncabezadoController::class);
Route::resource('reticulas', App\Http\Controllers\ReticulaController::class);
Route::resource('vista_docentes', App\Http\Controllers\Vista_docenteController::class);
Route::resource('plan-temarios', App\Http\Controllers\PlanTemarioController::class);
Route::resource('plan-unidades', App\Http\Controllers\PlanUnidadeController::class);
Route::resource('plan-subtemas', App\Http\Controllers\PlanSubtemaController::class);
Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get("get_materias/{id_reticula}", [App\Http\Controllers\ReticulaController::class, 'getMaterias']);
Route::get("getDatos_materia", [App\Http\Controllers\PlanTemarioController::class, 'getDatos']);
Route::get("datos_materia", [App\Http\Controllers\PlanTemarioController::class, 'materias_datos()']);
Route::get("get_datos_unidades", [App\Http\Controllers\PlanUnidadeController::class, 'get_datos_unidades']);
Route::get("get_carreras/{id_carreras}", [App\Http\Controllers\Vista_docenteController::class, 'Listarcarrera']);
Route::get("get_temario/{id_temario}", [App\Http\Controllers\Vista_docenteController::class, 'datos_matDoc']);
Route::group(['middleware' => ['web']], function () {
    Route::resource('planeacion', App\Http\Controllers\PlaneacionController::class);
});







