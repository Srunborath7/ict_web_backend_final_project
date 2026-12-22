<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post("/login",[AuthController::class, "login"]);
Route::post("/register",[AuthController::class, "store"]);

Route::prefix('user')->middleware(['auth:sanctum',])->group(function(){
    Route::get('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
});

Route::prefix('categories')->group(function(){
    Route::get('/', [CategoryController::class, 'index']);
    Route::post('/', [CategoryController::class, 'store']);
    Route::get('/{id}', [CategoryController::class,'show']);
    Route::put('/{id}', [CategoryController::class, 'update']);
    Route::delete('/{id}', [CategoryController::class, 'destroy']);
});

Route::prefix("products")->group(function(){
    Route::get("/", [ProductController::class, 'index']);
    Route::post("/",[ProductController::class, "store"]);
    Route::put("/{id}",[ProductController::class, "update"]);
    Route::delete("/{id}",[ProductController::class, "destroy"]);
});