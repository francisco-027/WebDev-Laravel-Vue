<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Home', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');
// Route::get('/', [App\Http\Controllers\LandingController::class, 'index'])->name('landing');
// Route::get('/students', [App\Http\Controllers\StudentController::class, 'index'])->name('students');
// Route::get('/faculties', [App\Http\Controllers\FacultiesController::class, 'index'])->name('faculties');
// Route::get('/courses', [App\Http\Controllers\CoursesController::class, 'index'])->name('courses');
// Route::get('/subjects', [App\Http\Controllers\SubjectsController::class, 'index'])->name('subjects');

Route::get('products', function () {
    return Inertia::render('Products');
})->name('products');

Route::get('about', function () {
    return Inertia::render('About');
})->name('about');

Route::get('contacts', function () {
    return Inertia::render('Contacts');
})->name('contacts');

Route::get('cart', function () {
    return Inertia::render('Cart');
})->name('cart');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/settings.php';
