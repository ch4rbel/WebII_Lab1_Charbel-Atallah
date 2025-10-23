<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CRUD\CoursesCrudController;

Route::get('/', function () {
    return redirect('/courses');
});

Route::get('/create', function () {
    return redirect('/courses');
});

Route::resource('courses', CoursesCrudController::class);
