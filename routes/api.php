<?php

use App\Http\Controllers\MemeberController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('test', function () {
    return ["name" => "Rana", "age" => "24"];
});

Route::post('sinUp', [UserController::class, 'singUp']);
Route::post('logIn', [UserController::class, 'logIn']);
Route::group(['middleware' => 'auth:sanctum'], function () {
    
    Route::get('student', [StudentController::class, 'index']);
    Route::post('add', [StudentController::class, 'AddStudent']);
    Route::put('delete', [StudentController::class, 'StudentDelete']);
    Route::get('search/{name}', [StudentController::class, 'StudentsSearch']);
    Route::resource('member', MemeberController::class);
});
Route::post('logIn', [UserController::class, 'logIn'])->name('logIn');

Route::post('new', [UserController::class, 'new'])->name('new');