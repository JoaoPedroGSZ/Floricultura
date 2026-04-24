<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FloresController;
use App\Http\Controllers\LoginController;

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
    return view('login.index');
});
Route::get('/login', [LoginController::class, 'index'])->name('login.index');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
Route::post('/logout', [LoginController::class, 'logout'])->name('login.logout');

Route::post('/flores', [FloresController::class, 'store'])->name('flores.store');
Route::get('/flores', [FloresController::class, 'index'])->name('flores.index');
Route::get('/flores/create', [FloresController::class, 'create'])->name('flores.create');
Route::get('/flores/{flor}/edit', [FloresController::class, 'edit'])->name('flores.edit');
Route::put('/flores/{flor}', [FloresController::class, 'update'])->name('flores.update');
Route::delete('/flores/{flor}', [FloresController::class, 'destroy'])->name('flores.destroy');