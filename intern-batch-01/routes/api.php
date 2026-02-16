<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;


Route::get('/', function () {
    return view('welcome');
});


// Route::post('student-data-insert', [StudentController::class, 'store']);
// Route::get('student-data-show', [StudentController::class, 'index']);
// Route::get('student-data-edit/{id}', [StudentController::class, 'show']);
// Route::put('student-data-update/{id}', [StudentController::class, 'update']);
// Route::delete('student-data-delete/{id}', [StudentController::class, 'destroy']);


// or
Route::apiResource('students', StudentController::class);
