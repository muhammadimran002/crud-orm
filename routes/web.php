<?php

use App\Http\Controllers\LecturerController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function() {

    return view('welcome');
});

Route::resource('/user', UserController::class);


Route::resource('/teacher', TeacherController::class);





