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
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

//Valores
//Route::resource('valores_investigacion',App\Http\Controllers\InvValoresController::class);
Route::resource('valores',App\Http\Controllers\InvValoresController::class);
Route::resource('aspectos',App\Http\Controllers\AspectosController::class);
Route::resource('lineas',App\Http\Controllers\InvLineasController::class);
Route::resource('resultados',App\Http\Controllers\InvResultadosController::class);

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



/// protocolos investigacion
Route::get("protocolos_investigacion",function(){
    return view("investigacion.protocolos.index");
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


//// inv_productos esperados 
Route::get("productos_investigacion",function(){
    return view("investigacion.productose.index");
});
