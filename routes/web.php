<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeacherController;
Route::get('/', function () {
    return view('welcome');
});

// routes/web.php

Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
Route::get('/teachers/create', [TeacherController::class, 'create'])->name('teachers.create');
Route::post('/teachers', [TeacherController::class, 'store'])->name('teachers.store');
Route::get('/teachers/{tid}', [TeacherController::class, 'show'])->name('teachers.show');
Route::get('/teachers/{tid}/edit', [TeacherController::class, 'edit'])->name('teachers.edit');
Route::put('/teachers/{tid}', [TeacherController::class, 'update'])->name('teachers.update');
Route::delete('/teachers/{tid}', [TeacherController::class, 'destroy'])->name('teachers.destroy');
