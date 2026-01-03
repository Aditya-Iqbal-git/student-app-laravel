<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TransactionController;

Route::get('/',[StudentController::class, 'index']);

Route::resource('students', StudentController::class)
    ->only(['index','store','show','destroy']);

Route::post('/transactions',[TransactionController::class,'store']);

//Route::get('/', function () {
//    return view('Students.index');
//});
