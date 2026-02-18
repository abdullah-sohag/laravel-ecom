<?php

use Illuminate\Support\Facades\Route;


// shop
require __DIR__.'/shop/basic.php';

Route::get('/user', function () {
    return view('users.user');
})->name('user')->middleware(['auth']);

// basic auth
require __DIR__.'/authentication/basic.php';
// google auth
require __DIR__.'/authentication/google.php';
// mail
require __DIR__.'/mails/mail.php';

// user and admin
Route::livewire('/admin', 'pages::admin.dashboard')->name('admin');
Route::livewire('/admin/product-category', 'pages::admin.ecom.category')->name('category');

Route::fallback(function () {
    return 'Request not found';
});
