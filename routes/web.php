<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentdbController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\Api\ApiStudentController;

//Route::get('show/{id}', function ($id) {
    //return "สวัสดี รหัส: " . $id;
//});



Route::get('/', [TestController::class, 'main']);
Route::get('/people', [TestController::class, 'people']);
Route::get('/major', [TestController::class, 'major']);   
Route::get('/contact', [TestController::class, 'contact']);
Route::get('/index', [TestController::class, 'index']);
Route::get('/api/students', [StudentController::class, 'index']);

// Route::get('students', [StudentController::class, 'index']);
// Route::post('students/create', [StudentController::class, 'create'])->name('student.create');
// Route::post('students/delete', [StudentController::class, 'delete'])->name('student.delete');
// Route::post('students/update', [StudentController::class, 'update'])->name('student.update');

Route::resource('studentdb',StudentdbController::class);
Route::resource('teachers',TeacherController::class);

Route::get('upload', [ImageController::class, 'index']);
Route::post('upload', [ImageController::class, 'store'])->name('upload.store');
Route::get('studentdb/{id}/upload-image', [ImageController::class, 'uploadForStudent'])->name('studentdb.upload_image');
Route::get('/api/students', [ApiStudentController::class, 'index']);
