<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AuthController\RegisterController;
use App\Http\Controllers\AuthController\LoginController;


use function Symfony\Component\Translation\t;

Route::get('/', function () {
    return to_route('tasks.index');
})->name('home');

Route::get('/index', function () {
    return view('index');
})->name('index');

Route::get('/register', function(){
    return view('User.register');
})->name('register');

Route::get('/home', function () {
    return view('home');
});


Route::post('/register', [RegisterController::class,'register'])->name('user.register');

Route::post('/login', [LoginController::class,'login'])->name('user.login');

Route::get('/login', function(){
    return view('User.login');
})->name('login');

Route::middleware(['auth'])->group(function () {
    Route::get('/', function () {
        // Uses first & second middleware...
        return to_route('tasks.index');
    });
Route::resource('tasks', TaskController::class); 
  
});



