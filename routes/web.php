
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LodgeController;

// Welcome Page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Welcome Page (alternative URL)
Route::get('/welcome', function () {
    return view('welcome');
})->name('home');


Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');



Route::get('/admin/layout', function (){
    return view('admin.layout');
})->name('admin.layout');

Route::get('/lodge', function (){
    return view('lodge');
})->name('lodge');



use App\Http\Controllers\AuthController;

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');