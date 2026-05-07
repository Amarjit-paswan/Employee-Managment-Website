<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;


Route::get('/', function () {
    return view('auth.registration');
});

Route::get('/', [LoginController::class, 'index']);
   

Route::post('/', [LoginController::class, 'login'])
    ->name('login.submit');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');


Route::middleware(['auth', 'admin'])->group(function () {


    Route::resource('employee', EmployeeController::class);
    Route::get('/employee-export',
        [EmployeeController::class, 'export'])
        ->name('employee.export');
    
        });
 Route::resource('register', RegisterController::class);






