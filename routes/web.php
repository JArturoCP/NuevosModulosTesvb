<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InformeController;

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
Route::resource('plan-productos',App\Http\Controllers\PlanProductoController::class);
Route::resource('plan-subtemas',App\Http\Controllers\PlanSubtemaController::class);
Route::resource('plan-estrategias',App\Http\Controllers\PlanEstrategiaController::class);
// Route::resource('informes',App\Http\Controllers\InformeController::class);
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


/****  RUTAS DE INVESTIGACION  *****/

Route::get("convocatoria_investigacion",function(){
    return view("investigacion.convocatorias.index");
});


Route::get("evidencias_investigacion",function(){
    return view("investigacion.evidencias.index");
});

Route::get("roles_investigacion",function(){
    return view("investigacion.roles.index");
});
Route::get("resultados_investigacion",function(){
    return view("investigacion.resultados.index");
});
Route::get("protocolosinv_investigacion",function(){
    return view("investigacion.evidencias.index");
});

Route::get("lineas_investigacion",function(){
    return view("investigacion.lineas.index");
});
Route::get("protocolos_investigacion",function(){
    return view("investigacion.protocolos.index");
});
Route::get("aspectos_investigacion",function(){
    return view("investigacion.aspectos.index");
});


//// inv_valores
Route::get("valores_investigacion",function(){
    return view("investigacion.valores.index");
});

//// inv_investigadores
Route::get("investigadores_investigacion",function(){
    return view("investigacion.investigadores.index");
});

//// inv_asignaeva
Route::get("asignaeva_investigacion",function(){
    return view("investigacion.asignaeva.index");
});

//// inv_actividades
Route::get("actividades_investigacion",function(){
    return view("investigacion.actividades.index");
});

//// informes
Route::group(['prefix' => 'informes'], function () {
    Route::get('/index', [InformeController::class, 'index'])->name('informes.index');
});


