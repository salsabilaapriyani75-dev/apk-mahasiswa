<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MahasiswaController; 
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\ProdiController;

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
    return view('welcome');
});


Route::get('/dashboard', [HomeController::class, 'index'])
->middleware(['auth'])
->name('dashboard');

Route::get('/beranda', [HomeController::class, 'publik'])->name('home');
Route::get('/mahasiswa/{id}', [HomeController::class, 'show']);

Route::get('/admin/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
Route::get('/admin/mahasiswa/create', [MahasiswaController::class, 'create'])->name('mahasiswa.create');
Route::post('/admin/mahasiswa/store', [MahasiswaController::class, 'store'])->name('mahasiswa.store');
Route::get('/mahasiswa/{id}/edit', [MahasiswaController::class, 'edit'])->name('mahasiswa.edit');
Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'update'])->name('mahasiswa.update');
Route::delete('/admin/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');
Route::get('/get-prodi/{jurusan}', [MahasiswaController::class, 'getProdi']);
Route::get('/admin/mahasiswa/{id}', [MahasiswaController::class, 'show'])->name('admin.mahasiswa.show'); 

Route::get('/admin/jurusan', [JurusanController::class, 'index']); 
Route::get('/admin/jurusan/create', [JurusanController::class, 'create'])->name('jurusan.create');
Route::post('/admin/jurusan/store', [JurusanController::class, 'store'])->name('jurusan.store');
Route::get('/jurusan/{id}/edit', [JurusanController::class, 'edit'])->name('jurusan.edit');
Route::put('/jurusan/{id}', [JurusanController::class, 'update'])->name('jurusan.update');
Route::delete('/admin/jurusan/{jurusan}', [JurusanController::class, 'destroy'])->name('jurusan.destroy');

Route::get('/admin/prodi', [ProdiController::class, 'index']); 
Route::get('/admin/prodi/create', [ProdiController::class, 'create'])->name('prodi.create');
Route::post('/admin/prodi/store', [ProdiController::class, 'store'])->name('prodi.store');
Route::get('/prodi/{id}/edit', [ProdiController::class, 'edit'])->name('prodi.edit');
Route::put('/prodi/{id}', [ProdiController::class, 'update'])->name('prodi.update');
Route::delete('/admin/prodi/{prodi}', [ProdiController::class, 'destroy'])->name('prodi.destroy');

require __DIR__.'/auth.php';