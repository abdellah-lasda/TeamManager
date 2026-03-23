<?php

use App\Http\Controllers\EmployeController;
use App\Http\Controllers\ProjetController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TestController;
use App\Models\Employe;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test',[TestController::class,'test']);
Route::resource('employes', EmployeController::class);
Route::resource('services', ServiceController::class);
Route::resource('projets', ProjetController::class);