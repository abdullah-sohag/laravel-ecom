<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\passwordChange;
use App\Http\Controllers\profile_edit;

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

Route::get('/profile-edit',[profile_edit::class, 'index'])->name('change.profile')->middleware(['auth','password.confirm']);
Route::post('/update-profile',[profile_edit::class, 'store'])->name('update.profile')->middleware(['auth']);