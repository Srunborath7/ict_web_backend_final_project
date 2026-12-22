<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get("/login", [UserController::class, 'showLogin'])->name('login');
Route::get("/register", [UserController::class, 'showRegister'])->name('register');

Route::post("/login", [UserController::class, 'login'])->name('login.post');
Route::post("/register", [UserController::class, 'register'])->name('register.post');

Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
Route::get("/courses", [CourseController::class, 'index'])->name('courses');
Route::post("/courses", [CourseController::class, 'store'])->name('courses.store');
Route::put("/courses/{id}", [CourseController::class, 'update'])->name('courses.update');
Route::delete("/courses/{id}", [CourseController::class, 'destroy'])->name('courses.destroy');