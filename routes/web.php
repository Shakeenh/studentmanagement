<?php

use App\Http\Controllers\StudentmanagementController;
use App\Models\studentmanagement;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('students/index');
// });


Route::get('/', [StudentmanagementController::class, 'index'])->name('students-index');
Route::get('/create', [StudentmanagementController::class, 'create'])->name('create');
Route::post('/store', [StudentmanagementController::class, 'store'])->name('store');
Route::get('/edit/{id}', [StudentmanagementController::class, 'edit'])->name('student-edit');
Route::post('/student/edit/{id}', [StudentmanagementController::class, 'update'])->name('student-update');
Route::post('/student/delete/{id}', [StudentmanagementController::class, 'delete'])->name('student-delete');
