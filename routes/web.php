<?php

use App\Http\Controllers\ClassController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::resource('classes', ClassController::class);

Route::resource('subjects', SubjectController::class);

Route::resource('divisions', DivisionController::class);

Route::resource('teachers', TeacherController::class);
