<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia; // We need this import

// 1. Landing Page (Home)
Route::get('/', function () {
    return Inertia::render('Landing'); // Loads resources/js/Pages/Landing.vue
})->name('home');

// 2. Products Page
Route::get('/products', function () {
    return Inertia::render('Products'); // Loads resources/js/Pages/Products.vue
})->name('products');

// 3. About Us Page
Route::get('/about', function () {
    return Inertia::render('AboutUs'); // Loads resources/js/Pages/AboutUs.vue
})->name('about');

// 4. Contact Us Page
Route::get('/contact', function () {
    return Inertia::render('ContactUs'); // Loads resources/js/Pages/ContactUs.vue
})->name('contact');

// Keep the default Breeze auth routes here if you installed them
require __DIR__.'/auth.php';