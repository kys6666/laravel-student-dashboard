<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/students', [StudentController::class, 'index'])->name('students.index');

Route::get('/students/{id}', [StudentController::class, 'show'])
    ->whereNumber('id');

Route::post('/students', [StudentController::class, 'store']);

Route::put('/students/{id}', [StudentController::class, 'update'])
    ->whereNumber('id');

Route::delete('/students/{id}', [StudentController::class, 'destroy'])
    ->whereNumber('id');

Route::get('/students/strand/{strand}', [StudentController::class, 'byStrand'])
    ->whereAlpha('strand');