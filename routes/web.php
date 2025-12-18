<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama → redirect ke halaman contacts
Route::get('/', function () {
    return redirect()->route('contacts.index');
});

// Halaman dashboard Breeze (hanya jika login)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// Import route autentikasi Breeze
require __DIR__.'/auth.php';

// Semua fitur Contacts HARUS login
Route::middleware(['auth'])->group(function () {
    Route::resource('contacts', ContactController::class);
});
