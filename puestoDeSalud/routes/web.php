<?php


use App\Http\Controllers\AuthController;


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CitasController;
use App\Http\Controllers\MedicamentosController;
use App\Http\controllers\InsumosController;
use App\Http\Controllers\ActualizacionInsumosController;
use App\Http\Controllers\ActualizacionMedicamentosController;
use App\Http\Controllers\EmpleadosController;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\UsuarioRolController;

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


Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard')->middleware('auth.session');


Route::middleware('auth.session')->group(function () {

    route::resource('citas',Citascontroller::class);
    route::resource('medicamentos',MedicamentosController::class);
    route::resource('insumos',InsumosController::class);
    route::resource('actualizaciones',ActualizacionInsumosController::class);
    route::resource('actualizaciones_medicamentos',ActualizacionMedicamentosController::class);
    route::resource('empleados',EmpleadosController::class);
    route::resource('usuarios',UsuariosController::class);
    route::resource('roles',RolesController::class);

});





route::resource('citas',Citascontroller::class);
route::resource('medicamentos',MedicamentosController::class);
route::resource('insumos',InsumosController::class);
route::resource('actualizaciones',ActualizacionInsumosController::class);
route::resource('actualizaciones_medicamentos',ActualizacionMedicamentosController::class);
route::resource('empleados',EmpleadosController::class);
route::resource('usuarios',UsuariosController::class);
route::resource('roles',RolesController::class);

Route::get('usuario-rols', [UsuarioRolController::class,'index'])->name('usuario-rols.index');
Route::get('usuario-rols/{usuario}/edit', [UsuarioRolController::class,'edit'])->name('usuario-rols.edit');
Route::put('usuario-rols/{usuario}', [UsuarioRolController::class,'update'])->name('usuario-rols.update');
Route::delete('usuario-rols/{usuario}', [UsuarioRolController::class,'destroy'])->name('usuario-rols.destroy');








Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.post');
Route::get('logout', [AuthController::class, 'logout'])->name('logout');
