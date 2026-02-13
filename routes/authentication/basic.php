<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\passwordChange;


// email vrify
Route::get('/email-veryfied', function () {
    return view('users.verifyEmail');
})->name('userVE')->middleware(['verified']);

// confirm Password
Route::get('/to-confirm-password', function () {
    return 'confirm password successfully';
})->middleware(['password.confirm','auth','verified']);

// change password
Route::get('/change-password',[passwordChange::class, 'index'])->name('change.password')->middleware(['auth']);
