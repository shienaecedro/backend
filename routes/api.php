<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CarouselItemsController; 
use App\Http\Controllers\Api\UserController; 
use App\Http\Controllers\Api\AuthController; 

/*
    For grouping routes that share the same controller, use Route::controller() method. 
    This allows you to define a group of routes that are handled by the same controller.

*/


Route::controller(AuthController::class)->group(function () {
    Route::post('/login', 'login')->name('login')->name('user.login');
    Route::post('/logout', 'logout')->name('logout');
});

// Route::post('/login', [AuthController::class, 'login']);
// Route::post('/logout', [AuthController::class, 'login']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::controller(CarouselItemsController::class)->group(function () {
    Route::get('/carousel', 'index');
    Route::get('/carousel/{id}', 'show');
    Route::post('/carousel', 'store');
    Route::put('/carousel/{id}', 'update');
    Route::delete('/carousel/{id}', 'destroy');
});


// Route::get('/user', [UserController::class, 'index']);
// Route::get('/user/{id}', [UserController::class, 'show']);
// Route::post('/user', [UserController::class, 'store'])->name('user.store');
// Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');
// Route::put('/user/email/{id}', [UserController::class, 'email'])->name('user.email');
// Route::put('/user/password/{id}', [UserController::class, 'password'])->name('user.password');
// Route::delete('/user/{id}', [UserController::class, 'destroy']);

 