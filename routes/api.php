<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CarouselItemsController; 
use App\Http\Controllers\Api\UserController; 
use App\Http\Controllers\Api\AuthController; 
use App\Http\Controllers\Api\ProfileController; 

/*
    For grouping routes that share the same controller, use Route::controller() method. 

*/

// public API routes

    Route::post('/login', [AuthController::class, 'login'])->name('user.login');
    Route::post('/user', [UserController::class, 'store'])->name('user.store');



// Private API routes that require authentication
Route::middleware('auth:sanctum')->group(function () {
   
    Route::post('/logout', [AuthController::class, 'logout'])->name('user.logout');

    // Admin apis
    Route::controller(UserController::class)->group(function () {
        Route::get('/user', 'index');
        Route::get('/user/{id}', 'show');
        Route::put('/user/{id}', 'update')->name('user.update');
        Route::put('/user/email/{id}', 'email')->name('user.email');
        Route::put('/user/password/{id}', 'password')->name('user.password');
        Route::delete('/user/{id}', 'destroy');
        Route::put('/user/image/{id}', 'image')->name('user.image');
    
    });

    Route::controller(CarouselItemsController::class)->group(function () {
        Route::get('/carousel', 'index');
        Route::get('/carousel/{id}', 'show');
        Route::post('/carousel', 'store');
        Route::put('/carousel/{id}', 'update');
        Route::delete('/carousel/{id}', 'destroy');
    });

    // User specific apis

    Route::get('/profile/show', [ProfileController::class, 'show']);
    Route::put('/profile/image', [ProfileController::class, 'image'])->name('profile.image');


});