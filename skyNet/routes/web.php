<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Clientes;
use App\Livewire\Cuentas;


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


Route::get('clientes',Clientes::class)->name('clientes');
Route::get('cuentas',Cuentas::class)->name('cuentas');
