<?php

use App\Http\Controllers\HospitalController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => 'auth'], function () {
  Route::get('/', function () {
    return view('welcome');
  })->name('home');

  Route::prefix('hospitals')->controller(HospitalController::class)->group(function () {
    Route::get('/', 'index')->name('hospitals.index');
    Route::get('/create', 'create')->name('hospitals.create');
    Route::post('/store', 'store')->name('hospitals.store');
    Route::get('/{hospital:id}/edit', 'edit')->name('hospitals.edit');
    Route::put('/{hospital:id}/update', 'update')->name('hospitals.update');
    Route::get('/{hospital:id}', 'show')->name('hospitals.show');
    Route::delete('/{hospital:id}', 'destroy')->name('hospitals.destroy');
    Route::get('/input/search', 'searchHospital')->name('hospitals.search');
  });

  Route::prefix('patients')->controller(PatientController::class)->group(function () {
    Route::get('/', 'index')->name('patients.index');
    Route::get('/create', 'create')->name('patients.create');
    Route::post('/store', 'store')->name('patients.store');
    Route::get('/{patient:id}/edit', 'edit')->name('patients.edit');
    Route::put('/{patient:id}/update', 'update')->name('patients.update');
    Route::get('/{patient:id}', 'show')->name('patients.show');
    Route::delete('/{patient:id}', 'destroy')->name('patients.destroy');
  });
});

Route::controller(UserController::class)->group(function () {
  Route::get('/login', 'loginPage')->name('login');
  Route::post('/login', 'login')->name('login.action');
  Route::post('/logout', 'logout')->name('logout');
});