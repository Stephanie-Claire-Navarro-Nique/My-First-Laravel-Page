<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/student', function(){
    return view('student');
});

Route::get('/profile', function(){
    $fname = "Stephanie Claire";
    $lname = "Nique";
    $course = "BSIT";
    $year_level = "2nd Year";

    return view('profile', compact('fname', 'lname', 'course', 'year_level'));
});

Route::get('/studentinfo', [StudentController::class, 'index']);