<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Auth\RegisterController;
use App\Http\Controllers\Web\Auth\LoginController;
use App\Http\Controllers\Web\Auth\UserController;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\Category\MainCategoryController;
use App\Http\Controllers\Web\Category\SubCategoryController;
use App\Http\Controllers\Web\Category\ChildCategoryController;

Route::get('/', function() {
    return redirect()->route('login');
});

// Register routes (guest only)
Route::middleware('guest')->group(function() {
    Route::get('/register', [RegisterController::class, 'showRegister'])->name('register.form');
    Route::post('/register', [RegisterController::class, 'register'])->name('register');

    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
});

// Logout (authenticated only)
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Protected routes (authenticated users only)
Route::middleware('auth')->group(function() {

    // Dashboard / Index
    Route::get('/index', [ProductController::class, 'index'])->name('index');

    // Edit profile routes
    Route::get('/profile/edit', [UserController::class, 'editProfile'])->name('edit-profile');
    Route::put('/profile/update', [UserController::class, 'updateProfile'])->name('update-profile');

    // Search route (only authenticated users can access search)
    Route::get('/search', [ProductController::class, 'search'])->name('search');
    // Main Category routes
    Route::resource('maincategory', MainCategoryController::class);
    Route::patch('/maincategory/{id}/toggle', [MainCategoryController::class, 'toggleStatus'])->name('maincategory.toggle');

    // Sub Category routes
    Route::resource('subcategory', SubCategoryController::class);
    Route::patch('/subcategory/{id}/toggle', [SubCategoryController::class, 'SubtoggleStatus'])->name('subcategory.toggle');

    // Child Category routes
    Route::resource('childcategory', ChildCategoryController::class);
    Route::patch('/childcategory/{id}/toggle', [ChildCategoryController::class, 'ChildtoggleStatus'])->name('childcategory.toggle');
    
    // Add any other protected routes here
});