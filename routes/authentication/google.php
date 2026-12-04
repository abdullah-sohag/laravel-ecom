<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\googleController;


// google login
Route::get('/auth/redirect-google',[googleController::class,'redirectGoogle'])->name('google.redirect');
Route::get('/auth/google/callback',[googleController::class,'callbackGoogle'])->name('google.callback'); //env GOOGLE_CLIENT_REDIRECT path use in this path
