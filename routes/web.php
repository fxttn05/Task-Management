<?php

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\CatatanController;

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
// route

// login
Route::get('/login',[LoginController::class, 'login'])->name('login');
Route::post('/loginuser',[LoginController::class, 'loginproses'])->name('loginuser');
Route::get('/register',[LoginController::class, 'register'])->name('register');
Route::post('/registeruser',[LoginController::class, 'registeruser'])->name('registeruser');
Route::get('/logout',[LoginController::class, 'logout'])->name('logout');

// khusus user biasa
Route::group(['middleware' => ['auth', 'hakakses:tidak']], function(){
    
    // dashboard index
    Route::get('/',[Controller::class, 'Home'])->name('home');
    
    // profil
    Route::get('/profil',[Controller::class, 'Profile'])->name('profil');
    Route::get('/editprofil',[Controller::class, 'EditProfil'])->name('editProfil');
    Route::post('/profiledit',[Controller::class, 'ProfileEdit'])->name('profilEdit');
    Route::post('/passwordedit',[Controller::class, 'UpdatePassword'])->name('updatePassword');
    
    // matakuliah
    Route::group(['prefix' => 'tugas', 'as' => 'tugas.'], function () {
        // matakuliah
        Route::get('/matakuliah', [TugasController::class, 'matakuliah'])->name('home');
        Route::post('/tambahmatakuliah', [TugasController::class, 'TambahMatakuliah'])->name('tambahMatakuliah');
        Route::post('/updatematakuliah/{id}', [TugasController::class, 'UpdateMatakuliah'])->name('updateMatakuliah');
        Route::get('/deletematakuliah/{id}', [TugasController::class, 'DeleteMatakuliah'])->name('deleteMatakuliah');
        
        // tugas
        Route::get('/tugas/{id}', [TugasController::class, 'tugas'])->name('tugas');
        Route::post('/tambahtugas', [TugasController::class, 'TambahTugas'])->name('tambahTugas');
        Route::post('/updatematugas/{id}', [TugasController::class, 'UpdateTugas'])->name('updateTugas');
        Route::get('/deletetugas/{id}', [TugasController::class, 'DeleteTugas'])->name('deleteTugas');
    });
        
    Route::get('/catatan', [CatatanController::class, 'Catatan'])->name('catatan');
    Route::post('/tambahcatatan', [CatatanController::class, 'TambahCatatan'])->name('tambahCatatan');
    Route::post('/updatecatatan/{id}', [CatatanController::class, 'UpdateCatatan'])->name('updateCatatan');
    Route::get('/deletecatatan/{id}', [CatatanController::class, 'DeleteCatatan'])->name('deleteCatatan');
});
        
Route::group(['middleware' => ['auth', 'hakakses:ya']], function(){
    Route::get('/admin',[Controller::class, 'HomeAdmin'])->name('homeAdmin');
    Route::get('/statistik',[Controller::class, 'StatistikAdmin'])->name('statistikAdmin');
    
    // kelola user
    Route::get('/user',[Controller::class, 'KelolaUserAdmin'])->name('kelolaUserAdmin');
    Route::post('/tambahuser',[Controller::class, 'TambahUserAdmin'])->name('tambahUserAdmin');
    Route::post('/updateuser/{id}',[Controller::class, 'UpdateUserAdmin'])->name('updateUserAdmin');
    Route::get('/deleteuser/{id}',[Controller::class, 'DeleteUserAdmin'])->name('deleteUserAdmin');
    
});

