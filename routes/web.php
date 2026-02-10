<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('overview');
})->name('overview');

Route::get('/overview', function () {
    return view('overview');
})->name('overview');

Route::get('/tournaments', function () {
    return view('tournaments');
})->name('tournaments');

Route::get('/leaderboard', function () {
    return view('leaderboard');
})->name('leaderboard');

Route::get('/school', function () {
    return view('school-of-spades');
})->name('school');

Route::get('/wallet', function () {
    return view('wallet');
})->name('wallet');

Route::get('/rewards', function () {
    return view('rewards');
})->name('rewards');

Route::get('/animations', function () {
    return view('animations');
})->name('animations');

Route::get('/sales', function () {
    return view('salesfunnel');
})->name('sales');

Route::get('/settings', function () {
    return view('settings');
})->name('settings');

Route::get('/logout', function () {
    return redirect('/');
})->name('logout');
