<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\Role;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;


use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\usersController;
use App\Http\Controllers\Admin\dokumenController;
use App\Http\Controllers\Admin\profileController as AdminProfileController;
use App\Http\Controllers\Admin\file_penunjangController as FilePenunjangAdminController;
use App\Http\Controllers\Admin\PrediksiController as AdminPrediksiController;



use App\Http\Controllers\Petugas\PetugasController;
use App\Http\Controllers\Petugas\KnnController;
use App\Http\Controllers\Petugas\PrediksiController;
use App\Http\Controllers\Petugas\profileController as PetugasProfileController;
use App\Http\Controllers\Petugas\dokumenController as PetugasDokumenController;
use App\Http\Controllers\Petugas\file_penunjangController as FilePenunjangPetugasController;




use App\Http\Controllers\PerangkatDaerah\PerangkatDaerahController;
use App\Http\Controllers\PerangkatDaerah\file_uploadController;
use App\Http\Controllers\PerangkatDaerah\file_penunjangController;
use App\Http\Controllers\PerangkatDaerah\profileController;


Route::get('/', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);



Route::middleware(['auth', Role::class . ':admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    
    Route::get('/profile/edit', [AdminProfileController::class, 'edit'])->name('profile.edit_profile');
    Route::post('/profile/update', [AdminProfileController::class, 'update'])->name('profile.update');

    
    Route::get('/users', [usersController::class, 'index'])->name('users');
    Route::post('/users/store', [usersController::class, 'store'])->name('users.store');
    Route::delete('/users/{id}', [usersController::class, 'destroy'])->name('users.destroy');
    Route::get('/users/{user}/show', [usersController::class, 'show'])->name('users.show');
    Route::put('/users/{user}', [usersController::class, 'update'])->name('users.update');

    
    Route::get('/dokumen', [dokumenController::class, 'index'])->name('dokumen');
    Route::get('/dokumen/{id}', [DokumenController::class, 'show'])->name('dokumen.show');
    Route::put('/dokumen/{id}', [DokumenController::class, 'update'])->name('dokumen.update');

    
    Route::get('/file_penunjang', [FilePenunjangAdminController::class, 'index'])->name('file_penunjang');
    Route::get('/file_penunjang/create', [FilePenunjangAdminController::class, 'create'])->name('file_penunjang.create');
    Route::post('/file_penunjang/store', [FilePenunjangAdminController::class, 'store'])->name('file_penunjang.store');
    Route::get('/file_penunjang/{id}', [FilePenunjangAdminController::class, 'show'])->name('file_penunjang.show');
    Route::get('/file_penunjang/{id}/edit', [FilePenunjangAdminController::class, 'edit'])->name('file_penunjang.edit');
    Route::put('/file_penunjang/{id}/update', [FilePenunjangAdminController::class, 'update'])->name('file_penunjang.update');
    Route::delete('/file_penunjang/{id}', [FilePenunjangAdminController::class, 'destroy'])->name('file_penunjang.destroy');

    
    Route::get('/prediksi', [AdminPrediksiController::class, 'index'])->name('petugas.prediksi.index');
});


Route::middleware(['auth', Role::class . ':petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/', [PetugasController::class, 'index'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    
    Route::get('/dokumen', [PetugasDokumenController::class, 'index'])->name('dokumen');
    Route::get('/dokumen/{id}', [PetugasDokumenController::class, 'show'])->name('dokumen.show');
    Route::put('/dokumen/{id}', [PetugasDokumenController::class, 'update'])->name('dokumen.update');

    
    Route::get('/profile/edit', [PetugasProfileController::class, 'edit'])->name('profile.edit_profile');
    Route::post('/profile/update', [PetugasProfileController::class, 'update'])->name('profile.update');

    
    Route::get('/file_penunjang', [FilePenunjangPetugasController::class, 'index'])->name('file_penunjang');

    
    Route::get('/predict/{file}', [KnnController::class, 'predict'])->name('knn.predict');

    
    Route::get('/prediksi', [PrediksiController::class, 'index'])->name('petugas.prediksi.index');
});


Route::middleware(['auth', Role::class . ':perangkat daerah'])->prefix('perangkat_daerah')->name('perangkat_daerah.')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/', [PerangkatDaerahController::class, 'index'])->name('dashboard');

    
    Route::get('/profile/edit', [profileController::class, 'edit'])->name('profile.edit_profile');
    Route::post('/profile/update', [profileController::class, 'update'])->name('profile.update');

    
    Route::get('/file_upload', [file_uploadController::class, 'index'])->name('file_upload.index');
    Route::get('/file_upload/create', [file_uploadController::class, 'create'])->name('file_upload.create');
    Route::post('/file_upload/store', [file_uploadController::class, 'store'])->name('file_upload.store');
    Route::get('/file_upload/{id}', [file_uploadController::class, 'show'])->name('file_upload.show');
    Route::delete('/file_upload/{id}', [file_uploadController::class, 'destroy'])->name('file_upload.destroy');
    Route::put('/file_upload/{id}', [file_uploadController::class, 'update'])->name('file_upload.update');

    
    Route::get('/file_penunjang', [file_penunjangController::class, 'index'])->name('file_penunjang.index');
});
