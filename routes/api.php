<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\UserauthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('test',function(){
    return ["status" => "success", "message" => "Hello World!"];
});

Route::group(['middleware' => "auth:sanctum"], function () {
    
    Route::get('students',[StudentController::class,'list']);
    Route::post('add-student',[StudentController::class,'addStudent']);
    Route::put('update-student',[StudentController::class,'updateStudent']);
    Route::delete('delete-student/{id}',[StudentController::class,'deleteStudent']);
    Route::get('search-student/{name}',[StudentController::class,'searchStudent']);
});

Route::get('login',[UserauthController::class,'login'])->name('login');


//s: api toplu denetyeyiciler, kaynak denetleyiciler

Route::resource('member', MemberController::class);

//t : sactum ile api kaydı

Route::post('login',[UserauthController::class,'login']);
Route::post('signup',[UserauthController::class,'signup']);
