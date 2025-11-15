<?php

use Illuminate\Support\Facades\Route;
use App\Http\controllers\ClientesController;
use App\Livewire\Productos;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

//route::resource('clientes',ClientesController::class);


route::get('productos',Productos::class)->name('productos');

