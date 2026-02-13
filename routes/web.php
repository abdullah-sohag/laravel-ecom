<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/user', function () {
    return view('users.user');
})->name('user')->middleware(['auth']);

// basic auth
require __DIR__.'/authentication/basic.php';
// google auth
require __DIR__.'/authentication/google.php';
// mail
require __DIR__.'/mails/mail.php';

Route::fallback(function () {
    return 'Request not found';
});
