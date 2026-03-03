<?php

use App\Http\Controllers\Student;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User;

//Get Students list(Home Page)
Route::get('/', [Student::class , 'studentsList' ]);
//Routes for adding students(get and post)
Route::get('/add', [Student::class, 'getAdd']);
Route::post('/add', [Student::class, 'postAdd']);
//Route for Deleteing a student
Route::post('/delete', [Student::class, 'postDelete']);
// Routes for updating student(get and post)
Route::get('update/{id}', [Student::class, 'getUpdate']);
Route::post('/update', [Student::class, 'postUpdate']);


// Route for search
Route::post('/search', [Student::class, 'postSearch']);