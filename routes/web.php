<?php
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/',[StudentController::class,'show'])->name('home');
Route::get('/student/{id}',[StudentController::class,'showsingle'])->name('view.student');
Route::post('/add',[StudentController::class,'addstudent'])->name('addStudent');
Route::post('/update/{id}',[StudentController::class,'updatestudent'])->name('update.student');
Route::get('/updatepage/{id}',[StudentController::class,'updatepage'])->name('update.page');
route::get('/delete/{id}',[StudentController::class,'deletestudent'])->name('delete.student');
route::view('/newstudent','addstudent');
