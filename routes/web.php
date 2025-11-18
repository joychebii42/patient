<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController; 

Route::get('/', function () {
    return view('welcome');
});

Route::post('/register', [PatientController::class, 'registerUser']);
Route::get('/dashboard', [PatientController::class, 'dashboard'])->middleware('auth')->name('dashboard');
Route::post('/logout', [PatientController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/login', [PatientController::class, 'login'])->name('login');
Route::post('/login', [PatientController::class, 'loginUser']);
Route::get('/register', [PatientController::class, 'register'])->name('register');

// Patient Management Routes
Route::get('/patients', [PatientController::class, 'patients'])->middleware('auth')->name('patients.index');
Route::get('/patients/create', [PatientController::class, 'createPatient'])->middleware('auth')->name('patients.create');
Route::post('/patients', [PatientController::class, 'storePatient'])->middleware('auth')->name('patients.store');
Route::get('/patients/{patient}', [PatientController::class, 'showPatient'])->middleware('auth')->name('patients.show');
Route::get('/patients/{patient}/edit', [PatientController::class, 'editPatient'])->middleware('auth')->name('patients.edit');
Route::put('/patients/{patient}', [PatientController::class, 'updatePatient'])->middleware('auth')->name('patients.update');
Route::delete('/patients/{patient}', [PatientController::class, 'destroyPatient'])->middleware('auth')->name('patients.destroy');